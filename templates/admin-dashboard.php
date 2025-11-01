<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wrap">
  <h1>Energielabel Dashboard</h1>

  <div class="elc-stats">
    <div class="elc-card"><div class="elc-card-value"><?php echo (int)$counts['last_week']; ?></div><div class="elc-card-label">Afgelopen week</div></div>
    <div class="elc-card"><div class="elc-card-value"><?php echo (int)$counts['last_month']; ?></div><div class="elc-card-label">Afgelopen maand</div></div>
    <div class="elc-card"><div class="elc-card-value"><?php echo (int)$counts['last_year']; ?></div><div class="elc-card-label">Afgelopen jaar</div></div>
  </div>

  <h2>Gebruik afgelopen 7 dagen</h2>
  <table class="widefat">
    <thead><tr><th>Datum</th><th>Aantal</th></tr></thead>
    <tbody>
      <?php foreach ( $stats7 as $row ): ?>
        <tr><td><?php echo esc_html($row['date']); ?></td><td><?php echo (int)$row['count']; ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Gebruik afgelopen 30 dagen</h2>
  <table class="widefat">
    <thead><tr><th>Datum</th><th>Aantal</th></tr></thead>
    <tbody>
      <?php foreach ( $stats30 as $row ): ?>
        <tr><td><?php echo esc_html($row['date']); ?></td><td><?php echo (int)$row['count']; ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


