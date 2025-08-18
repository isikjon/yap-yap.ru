<?php 
	defined('_ASTEXE_') or die('No access');
?>
<script>
	function boxberry_PrepareObj(id) {
		current_obtaining_mode = id;
		callback_nextStep = 'nextStep_boxberry';
	}
	
	function dpd_PrepareObj(id) {
		current_obtaining_mode = id;
		callback_nextStep = 'nextStep_dpd';
	}
	
	
	function get_in_office_PrepareObj(id) {
		current_obtaining_mode = id;
		callback_nextStep = 'nextStep_get_in_office';
	}
	
	function sdek_PrepareObj(id) {
		current_obtaining_mode = id;
		callback_nextStep = 'nextStep_sdek';
	}
	
	
	function simple_delivery_PrepareObj(id) {
		current_obtaining_mode = id;
		callback_nextStep = 'nextStep_simple_delivery';
	}
	
	function setCurrentObtainingMode(id, handler) {
		let callback = handler + '_PrepareObj';
		window[callback](id);
		let current_mode = document.querySelector('.visible');
		current_mode.classList.remove('visible');
		current_mode.classList.add('hidden');
		document.querySelector('#delivery_method_wrapper_one_' + id).classList.add('visible');
		document.querySelector('#delivery_method_wrapper_one_' + id).classList.remove('hidden');
		
		document.querySelector('.current_delivery_nav').classList.remove('current_delivery_nav');
		document.querySelector('#obtaining_mode_nav_' + id).classList.add('current_delivery_nav');
	}
</script>