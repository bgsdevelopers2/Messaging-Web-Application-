<?php
require_once('sess_auth.php');
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $_settings->info('title') ? e($_settings->info('title')) . ' | ' : '' ?><?= e($_settings->info('name')) ?></title>
  <link rel="icon" href="<?= e(validate_image($_settings->info('logo'))) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/adminlte.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/custom.css">
  <script src="<?= e(base_url) ?>plugins/jquery/jquery.min.js"></script>
  <script src="<?= e(base_url) ?>plugins/jquery-ui/jquery-ui.min.js"></script>
  <script>
    var _base_url_ = <?= json_encode(base_url) ?>;
  </script>
  <script src="<?= e(base_url) ?>dist/js/script.js"></script>
</head>
