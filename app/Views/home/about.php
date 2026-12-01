  <?php
  // Az Axelent 1990-ben indult — a tapasztalat éveit így nem kell évente kézzel frissíteni.
  $experienceYears = (int) date('Y') - 1990;
  ?>
  <!-- Mi az Axelent -->
  <section class="gap our-goal">
    <div class="heading">
      <figure>
        <img src="<?php echo img_src('logo-axelent.svg') ?>" alt="Bemutatkozik az Axelent">
      </figure>
      <span><?php echo $experienceYears ?> év tapasztalat az ipari biztonságban</span>
      <h2>Bemutatkozik az Axelent</h2>
    </div>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6" >
          <div class="data">
            <h4>Küldetés</h4>
            <p>Az Axelent küldetése 1990-es indulása óta az emberek védelme. Termékeik hozzájárulnak a gyártásban és a raktárakban dolgozó alkalmazottak biztonságos munkakörnyezetének megteremtéséhez.</p>
          </div>
          <div class="data p2">
            <h4>Amiért érdemes az Axelent termékeket választani</h4>
            <ul>
              <li>Gyorsan, egyszerűen telepíthető</li>
              <li>Könnyedén átalakítható, módosítható</li>
              <li>Okos megoldások, rugalmas kialakítás</li>              
              <li>Gyors szállítási határidő</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6" >
          <div class="data">
            <figure class="goal-img">
              <img src="<?php echo img_src('bemutatkozik_az_axelent.webp') ?>" alt="Bemutatkozik az Axelent" loading="lazy">
            </figure>                    
            <figure class="goal-mov">
              <svg class="goal-mov-text" viewBox="0 0 200 200" role="img" aria-label="<?php echo $experienceYears ?> év tapasztalat">
                <defs>
                  <path id="goalMovTextPath" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/>
                </defs>
                <circle cx="100" cy="100" r="100" fill="#fff"/>
                <text font-size="19" font-weight="800" letter-spacing="1" fill="#000">
                  <textPath href="#goalMovTextPath" textLength="488" lengthAdjust="spacing"><?php echo $experienceYears ?> ÉV TAPASZTALAT - <?php echo $experienceYears ?> ÉV TAPASZTALAT - </textPath>
                </text>
              </svg>
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 530.4 375"><defs><style>.cls-1{fill:#fff;stroke:#fff;stroke-width:60px;}.cls-1,.cls-2{stroke-linejoin:round;}.cls-2{stroke:#000;stroke-width:31.77px;}.cls-3{fill:#fd0;}</style></defs><title>axelentx</title><g id="Layer_2" data-name="Layer 2"><g id="Lager_1" data-name="Lager 1"><polygon class="cls-1" points="343.9 187.5 343.9 187.4 500.4 30 343.1 30 265.2 108.3 187.3 30 30 30 186.5 187.4 186.5 187.5 186.5 187.5 30.1 344.8 30.2 345 187.3 345 188.3 344 188.2 343.9 188.4 343.9 265.2 266.6 342 343.9 342.2 343.9 342.1 344 343.1 345 500.2 345 500.3 344.8 343.9 187.5"/><polygon class="cls-2" points="343.9 187.5 343.9 187.4 500.4 30 343.1 30 265.2 108.3 187.3 30 30 30 186.5 187.4 186.5 187.5 186.5 187.5 30.1 344.8 30.2 345 187.3 345 188.3 344 188.2 343.9 188.4 343.9 265.2 266.6 342 343.9 342.2 343.9 342.1 344 343.1 345 500.2 345 500.3 344.8 343.9 187.5"/><polygon class="cls-3" points="187.3 345 188.3 344 188.2 343.9 188.4 343.9 343.9 187.5 187.3 30 30 30 186.5 187.5 30.1 344.8 30.2 345 187.3 345"/></g></g></svg>
            </figure>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ./Mi az Axelent -->