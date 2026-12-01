<?php

namespace App\Libraries;

use App\Models\CategoryTreeModel;

/**
 * GA4 e-commerce események a dataLayerbe (GTM).
 *
 * Minden ár nettó HUF (ÁFA nélkül), a `purchase` eseménynél az ÁFA a `tax` mezőben megy.
 * Az item_id a variáns SKU-ja, az item_category* a termék kategória-útvonala.
 */
class Ecommerce
{
    public const CURRENCY = 'HUF';

    /** @var array<int, object>|null unas_id => kategória */
    private static ?array $categoryMap = null;

    /** @var array<int, int|null> master_id => kategória unas_id */
    private static array $masterCategoryCache = [];

    /**
     * Egy GA4 item.
     */
    public static function item(string $sku, string $name, float $unitPriceNet, int $quantity = 1, ?int $masterId = null): array
    {
        $item = [
            'item_id'   => trim($sku),
            'item_name' => trim($name),
        ];

        $item += self::categoryFields(self::categoryIdForMaster($masterId));

        $item['price'] = round($unitPriceNet, 2);
        $item['quantity'] = max(1, $quantity);

        return $item;
    }

    /**
     * Egy variáns nettó HUF egységára (akciós ár, ha van) — ugyanaz, mint amivel a kosárba kerül.
     */
    public static function variantUnitPriceNet(object $variant): float
    {
        return shop_price_breakdown(
            shop_eur_to_huf(shop_effective_net_price_eur($variant->price ?? 0, $variant->discount_price ?? null))
        )->net;
    }

    /**
     * Kosár-sor (ShoppingCartModel) nettó egységára.
     */
    public static function cartRowUnitPriceNet(object $row): float
    {
        $price = (float) ($row->price ?? 0);
        if ($price <= 0 && !empty($row->unit_price_gross)) {
            $vatRate = isset($row->vat_rate) ? (float) $row->vat_rate : null;
            $price = shop_net_from_gross((float) $row->unit_price_gross, $vatRate);
        }

        return $price;
    }

    /**
     * Kosár-sor => GA4 item. A mennyiség felülírható (pl. törlésnél / mennyiség-változásnál a különbözet).
     */
    public static function itemFromCartRow(object $row, ?int $quantity = null): array
    {
        return self::item(
            (string) ($row->sku ?? ''),
            (string) ($row->name ?? ''),
            self::cartRowUnitPriceNet($row),
            $quantity ?? (int) ($row->qty ?? 1),
            isset($row->master_id) ? (int) $row->master_id : null
        );
    }

    /**
     * Kosár-sorok => GA4 itemek.
     */
    public static function itemsFromCartRows(array $rows): array
    {
        return array_map(static fn ($row) => self::itemFromCartRow($row), $rows);
    }

    /**
     * Az `ecommerce` objektum: pénznem, érték (nettó összeg), itemek, plusz extra mezők.
     */
    public static function payload(array $items, array $extra = []): array
    {
        $value = 0.0;
        foreach ($items as $item) {
            $value += (float) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 1);
        }

        return array_merge([
            'currency' => self::CURRENCY,
            'value'    => round($value, 2),
        ], $extra, [
            'items' => array_values($items),
        ]);
    }

    /**
     * AJAX válaszba tehető esemény (a main.js `App.pushEcommerce` küldi a dataLayerbe).
     */
    public static function event(string $event, array $ecommerce): array
    {
        return [
            'event'     => $event,
            'ecommerce' => $ecommerce,
        ];
    }

    /**
     * Oldalba ágyazható <script>, ami betöltéskor a dataLayerbe küldi az eseményt.
     */
    public static function script(string $event, array $ecommerce): string
    {
        $json = json_encode(
            self::event($event, $ecommerce),
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );

        return '<script>window.dataLayer=window.dataLayer||[];'
            . 'dataLayer.push({ecommerce:null});'
            . 'dataLayer.push(' . $json . ');</script>';
    }

    /**
     * item_category … item_category5 a kategória-útvonalból (felülről lefelé).
     */
    private static function categoryFields(?int $categoryId): array
    {
        if (!$categoryId) {
            return [];
        }

        $map = self::categoryMap();
        $category = $map[$categoryId] ?? null;
        if (!$category || empty($category->pathIds)) {
            return [];
        }

        $fields = [];
        $level = 0;
        foreach (explode('/', (string) $category->pathIds) as $id) {
            if (!isset($map[(int) $id]) || $level >= 5) {
                continue;
            }
            $key = $level === 0 ? 'item_category' : 'item_category' . ($level + 1);
            $fields[$key] = trim((string) $map[(int) $id]->name);
            $level++;
        }

        return $fields;
    }

    private static function categoryIdForMaster(?int $masterId): ?int
    {
        if (!$masterId) {
            return null;
        }

        if (!array_key_exists($masterId, self::$masterCategoryCache)) {
            $row = \Config\Database::connect('shop')
                ->table('product_masters')
                ->select('category_id')
                ->where('id', $masterId)
                ->get()
                ->getRow();

            self::$masterCategoryCache[$masterId] = $row && $row->category_id ? (int) $row->category_id : null;
        }

        return self::$masterCategoryCache[$masterId];
    }

    private static function categoryMap(): array
    {
        if (self::$categoryMap === null) {
            self::$categoryMap = [];
            foreach ((new CategoryTreeModel())->findAll() as $category) {
                self::$categoryMap[(int) $category->unas_id] = $category;
            }
        }

        return self::$categoryMap;
    }
}
