<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wrap">
  <h1>Inzendingen</h1>
  <p>
    <a href="<?php echo esc_url( add_query_arg( ['export'=>'csv'] ) ); ?>" class="button button-primary">Exporteer CSV</a>
  </p>
  <table class="widefat">
    <thead><tr>
      <th>ID</th><th>Datum</th><th>Label</th><th>Score</th><th>IP</th><th>Agent</th>
    </tr></thead>
    <tbody>
      <?php foreach ( $data['rows'] as $r ): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo esc_html($r['submission_date']); ?></td>
          <td><?php echo esc_html($r['calculated_label']); ?></td>
          <td><?php echo (int)$r['calculated_score']; ?></td>
          <td><?php echo esc_html($r['user_ip']); ?></td>
          <td><?php echo esc_html(wp_trim_words($r['user_agent'], 12)); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php
    $pages = max(1, ceil( $data['total'] / 25 ));
    $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
  ?>
  <div class="tablenav">
    <div class="tablenav-pages">
      <?php for($i=1;$i<=$pages;$i++): ?>
        <?php if ( $i === $paged ): ?>
          <span class="page-numbers current"><?php echo $i; ?></span>
        <?php else: ?>
          <a class="page-numbers" href="<?php echo esc_url( add_query_arg(['paged'=>$i]) ); ?>"><?php echo $i; ?></a>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
  </div>
</div>


