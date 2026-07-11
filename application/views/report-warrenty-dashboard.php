<!DOCTYPE html>

<html>
<head>
<!-- TABLES CSS CODE -->
<?php include"comman/code_css_form.php"; ?>
<!-- </copy> -->  
</head>
<body class="hold-transition skin-blue sidebar-mini">

<div class="wrapper">

 <?php include"sidebar.php"; ?>

  <!-- Content Wrapper. Contains page content -->

  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?=$page_title;?>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo $base_url; ?>dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><?=$page_title;?></li>
      </ol>
    </section>



<!-- /.content -->
<section class="content">
  <div class="row">
    <!-- right column -->
    <div class="col-md-12">
     
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"><?= $this->lang->line('records_table'); ?></h3>
          <?php $this->load->view('components/export_btn',array('tableId' => 'report-data'));?>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          
          <table class="table table-bordered table-hover" id="report-data" >
            <thead>
            <tr class="bg-blue">
              <th style="">#</th>
              <th style=""><?= $this->lang->line('item_code'); ?></th>
              <th style=""><?= $this->lang->line('item_name'); ?></th>
              <th style=""><?= $this->lang->line('sale_date'); ?></th>
              <th style=""><?= $this->lang->line('warrenty'); ?></th>
              <th style=""><?= $this->lang->line('serial_number'); ?></th>
              <th style=""><?= $this->lang->line('customer_name'); ?></th>
              <th style=""><?= $this->lang->line('mobile'); ?></th>
              <th style=""><?= $this->lang->line('phone'); ?></th>
              <th style=""><?= $this->lang->line('claim_note'); ?></th>
              <th style=""><?= $this->lang->line('delivery_date'); ?></th>
              <th style=""><?= $this->lang->line('warrenty_claim_status'); ?></th>
            </tr>
            </thead>
            <tbody id="tbodyid">
            <?php echo $this->reports->show_warranty_dashboard_report(); ?>
          </tbody>
          </table>
          
          
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>

  </div>
  <!-- /.content-wrapper -->

 <?php include"footer.php"; ?>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->

  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- SOUND CODE -->

<?php include"comman/code_js_sound.php"; ?>

<!-- TABLES CODE -->

<?php include"comman/code_js_form.php"; ?>

<!-- TABLE EXPORT CODE -->

<?php include"comman/code_js_export.php"; ?>

<script src="<?php echo $theme_link; ?>js/report-warrenty-dashboard.js"></script>

<script src="<?php echo $theme_link; ?>js/ajaxselect/item_select_ajax.js"></script>  

<script>
   //Item Selection Box Search
   function getItemSelectionId() {
     return '#item_id';
   }
   //Item Selection Box Search - END
</script>





<script>

function updateWarrantyClaimStatus(id) {
    let status = document.getElementById('status_' + id).value;

    $.post("<?= base_url('reports/update_claim_status') ?>", {
        id: id,
        status: status
        '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response) {
        alert(response);
    });
}



</script>


<!-- Make sidebar menu hughlighter/selector -->

<script>$(".<?php echo basename(__FILE__,'.php');?>-active-li").addClass("active");</script>

</body>
</html>