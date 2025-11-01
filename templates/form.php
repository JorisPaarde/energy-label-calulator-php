<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="elc-form-wrapper">
  <?php if ( isset($_GET['elc_thanks']) ): ?>
    <div class="elc-alert elc-alert--success">
      <strong>Bedankt!</strong> Uw indicatie is berekend. Label: <?php echo esc_html($_GET['label'] ?? ''); ?>, score: <?php echo esc_html($_GET['score'] ?? ''); ?>.
    </div>
  <?php endif; ?>

  <form class="elc-form" method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
    <input type="hidden" name="action" value="<?php echo esc_attr( $vars['action'] ); ?>" />
    <?php wp_nonce_field( 'elc_form' ); ?>

    <h3>Energielabel berekenen</h3>

    <label>In welk jaar is uw woning gebouwd?
      <select name="building_year" required>
        <option value="">Maak een keuze</option>
        <?php
          $years = ['Voor 1945','1945-1964','1965-1974','1975-1987','1988-1999','2000-2005','2006-2012','2013-2020','2021 en later'];
          foreach ($years as $y) echo '<option value="'.esc_attr($y).'">'.esc_html($y).'</option>';
        ?>
      </select>
    </label>

    <label>Wat voor soort woning heeft u?
      <select name="house_type" required>
        <option value="">Maak een keuze</option>
        <?php foreach (['Vrijstaand','Twee-onder-een-kap','Hoekwoning','Tussenwoning','Appartement'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
      </select>
    </label>

    <label>Welk type appartement heeft u?
      <select name="apartment_type">
        <option value="">Niet van toepassing</option>
        <?php foreach (['Portiek','Galerij','Maisonnette','Benedenwoning','Bovenwoning'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
      </select>
    </label>

    <label>Wat is de gebruiksoppervlakte (m²)?
      <input type="number" name="size_m2" inputmode="numeric" min="10" max="1000" value="90" required />
    </label>

    <fieldset>
      <legend>Isolatie</legend>
      <label>Dakisolatie
        <select name="ins_roof" required>
          <?php foreach (['Geen','Matig','Goed','Zeer goed'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
      <label>Muur/Gevel isolatie
        <select name="ins_wall" required>
          <?php foreach (['Geen','Spouw','Gevel'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
      <label>Vloerisolatie
        <select name="ins_floor" required>
          <?php foreach (['Geen','Matig','Goed'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
      <label>Overige isolatie
        <select name="ins_other" required>
          <?php foreach (['Geen','Aanwezig'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
    </fieldset>

    <fieldset>
      <legend>Installaties</legend>
      <label>Welk type verwarming heeft u?
        <select name="heating" required>
          <?php foreach (['CV-ketel','Hybride warmtepomp','Warmtepomp'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
      <label>Welk type ventilatiesysteem heeft u?
        <select name="ventilation" required>
          <?php foreach (['Natuurlijk','Mechanisch','Gebalanceerde ventilatie','Gebalanceerde ventilatie met WTW'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
    </fieldset>

    <fieldset>
      <legend>Duurzame energie</legend>
      <label>Heeft u zonnepanelen?
        <select name="solar_panels" required>
          <?php foreach (['Nee','Ja'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
      <label>Welk type warmwatervoorziening heeft u?
        <select name="hot_water" required>
          <?php foreach (['CV-ketel','Elektrisch','Zonneboiler'] as $x) echo '<option value="'.esc_attr($x).'">'.esc_html($x).'</option>'; ?>
        </select>
      </label>
    </fieldset>

    <button type="submit" class="elc-button">Bereken Energielabel</button>
  </form>
</div>


