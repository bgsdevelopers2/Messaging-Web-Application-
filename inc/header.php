<head>
  <style>
    :root{
      --bg-img:url('<?= e(validate_image($_settings->info('cover'))) ?>');
    }
  </style>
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
  <style>
    #main-header{
        position:relative;
        background: radial-gradient(circle, rgba(0,0,0,0.48) 22%, rgba(0,0,0,0.39) 49%, rgba(0,212,255,0) 100%)!important;
    }
    #main-header:before{
        content:"";
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background-image:url('<?= e(validate_image($_settings->info('cover'))) ?>');
        background-repeat: no-repeat;
        background-size: cover;
        filter: drop-shadow(0px 7px 6px black);
        z-index:-1;
    }
  </style>
</head>
