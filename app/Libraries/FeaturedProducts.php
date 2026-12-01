<?php

namespace App\Libraries;

use App\Helpers\CategoryHelper;
use App\Models\ProductMasterModel;
use App\Models\ProductVariantModel;

/**
 * „Termékeink” sáv a termékcsalád-oldalakon (X-Guard, X-Tray, X-Protect, X-Store).
 *
 * Automatikus válogatás: a webshop egy fő kategóriájának (és al-kategóriáinak) aktív,
 * képes termékei, ár szerint csökkenő sorrendben — így a nagy termékek kerülnek előre.
 * A kártyák ugyanazt a mezőkészletet kapják, mint a webshop terméklistája (shop/product-card).
 */
class FeaturedProducts
{
    /**
     * @return object{category: object, items: array}|null  null, ha a kategória nem létezik vagy üres
     */
    public static function forCategorySlug(string $slug, int $limit = 10): ?object
    {
        $db = \Config\Database::connect('shop');

        $category = $db->table('category_tree')
            ->select('unas_id, name, slug, path')
            ->where('slug', $slug)
            ->groupStart()
                ->where('parent_id', 0)
                ->orWhere('parent_id IS NULL', null, false)
            ->groupEnd()
            ->get()
            ->getRow();

        if (!$category) {
            return null;
        }

        $activeStates = [
            ProductVariantModel::STATE_INSTOCK,
            ProductVariantModel::STATE_BACKORDER,
            ProductVariantModel::STATE_INQUIRE,
        ];
        $quotedStates = implode(', ', array_map(static fn ($state) => $db->escape($state), $activeStates));

        // ugyanaz a reprezentatív variáns, mint a webshop terméklistájában (akciós, majd legolcsóbb)
        $effectivePrice = 'CASE
                WHEN representative_variant.discount_price IS NOT NULL AND representative_variant.discount_price > 0
                     AND representative_variant.discount_price < representative_variant.price
                THEN representative_variant.discount_price
                ELSE representative_variant.price
            END';

        $items = $db->table('product_masters pm')
            ->select([
                'pm.id AS master_id',
                'pm.name AS name',
                'pm.slug AS master_slug',
                'representative_variant.slug AS variant_slug',
                'representative_variant.sku AS sku',
                'categories.path AS category_path',
                '(SELECT i.filename FROM images i WHERE i.master_id = pm.id ORDER BY i.position ASC, i.id ASC LIMIT 1) AS image',
                '(SELECT COUNT(*) FROM product_variants pv2 WHERE pv2.master_id = pm.id AND pv2.discount_price IS NOT NULL AND pv2.discount_price > 0 AND pv2.discount_price < pv2.price) AS has_discount_variant',
            ])
            ->join('category_tree AS categories', 'categories.unas_id = pm.category_id', 'left')
            ->join(
                'product_variants AS representative_variant',
                "representative_variant.id = (
                    SELECT pv.id
                    FROM product_variants pv
                    WHERE pv.master_id = pm.id
                        AND pv.state IN ({$quotedStates})
                    ORDER BY
                        CASE WHEN pv.discount_price IS NOT NULL AND pv.discount_price > 0 AND pv.discount_price < pv.price THEN 0 ELSE 1 END ASC,
                        CASE WHEN pv.price > 0 THEN 0 ELSE 1 END ASC,
                        CASE
                            WHEN pv.discount_price IS NOT NULL AND pv.discount_price > 0 AND pv.discount_price < pv.price
                            THEN pv.discount_price
                            ELSE pv.price
                        END ASC,
                        pv.id ASC
                    LIMIT 1
                )",
                'inner',
                false
            )
            ->where('pm.state', ProductMasterModel::STATE_ACTIVE)
            ->whereIn('pm.category_id', CategoryHelper::getDescendantIds((int) $category->unas_id))
            // csak képes termék kerül a sávba
            ->where('EXISTS (SELECT 1 FROM images i2 WHERE i2.master_id = pm.id)', null, false)
            ->orderBy($effectivePrice, 'DESC', false)
            ->orderBy('pm.name', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();

        if (empty($items)) {
            return null;
        }

        return (object) [
            'category' => $category,
            'items'    => $items,
        ];
    }
}
