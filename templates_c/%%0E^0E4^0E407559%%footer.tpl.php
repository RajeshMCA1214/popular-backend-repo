<?php /* Smarty version 2.6.25, created on 2022-10-08 19:10:42
         compiled from footer.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'footer.tpl', 10, false),)), $this); ?>
</div>
<div id="footer" >
		<p>
			Powered by
			<span class="font-grey-4">|</span>
			<a href="https://tasca.in" target="_blank">TASCA </a>
			<span class="font-grey-4"> - Version 2.0.3 |</span>
			<span class="font-grey-4">Developed by</span>
			<a href="https://devazo.co.in" target="_blank">Our Team</a>
			<span class="font-grey-4">Copyright &copy; <?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%Y') : smarty_modifier_date_format($_tmp, '%Y')); ?>
</span>
		</p>
		
	</div>

</body>
<link rel="stylesheet" href="css/plugins/datepicker/bootstrap-datepicker.min.css">
	<link rel="stylesheet" href="css/plugins/datepicker/bootstrap-datepicker.css">
	<script src="js/plugins/datepicker/bootstrap-datepicker.min.js"></script>
</html>