
	
	
	
	
	
	
	
	<script src="assets/js/jquery.2.1.1.min.js"></script>

	
	
	
	
	
	
		<script type="text/javascript">
		try { ace.settings.check('navbar', 'fixed') } catch (e) { }
		</script>

		<script type="text/javascript">
		try { ace.settings.check('main-container', 'fixed') } catch (e) { }
		</script>


		<script type="text/javascript">
		try { ace.settings.check('sidebar', 'fixed') } catch (e) { }
		</script>


		<script type="text/javascript">
		try { ace.settings.check('sidebar', 'collapsed') } catch (e) { }
		</script>
	
	<script type="text/javascript">
		window.jQuery || document.write("<script src='assets/js/jquery.min.js'>" + "<" + "/script>");
	</script>
	<script type="text/javascript">
		if ('ontouchstart' in document.documentElement) document.write("<script src='assets/js/jquery.mobile.custom.min.js'>" + "<" + "/script>");
	</script>
	
	
	
	
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/ace-elements.min.js"></script>
	<script src="assets/js/ace.min.js"></script>
	<script src="assets/js/jquery-ui.custom.min.js"></script>
	<script src="assets/js/jquery.ui.touch-punch.min.js"></script>
	<script src="assets/js/chosen.jquery.min.js"></script>
	<script src="assets/js/fuelux.spinner.min.js"></script>
	<script src="assets/js/bootstrap-datepicker.min.js"></script>
	<script src="assets/js/bootstrap-timepicker.min.js"></script>
	<script src="assets/js/moment.min.js"></script>
	<script src="assets/js/daterangepicker.min.js"></script>
	<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
	<script src="assets/js/bootstrap-colorpicker.min.js"></script>
	<script src="assets/js/jquery.knob.min.js"></script>
	<script src="assets/js/jquery.autosize.min.js"></script>
	<script src="assets/js/jquery.inputlimiter.1.3.1.min.js"></script>
	<script src="assets/js/jquery.maskedinput.min.js"></script>
	<script src="assets/js/bootstrap-tag.min.js"></script>
	<script type="text/javascript">
		jQuery(function ($) {
			$('#id-disable-check').on('click', function () {
				var inp = $('#form-input-readonly').get(0);
				if (inp.hasAttribute('disabled')) {
					inp.setAttribute('readonly', 'true');
					inp.removeAttribute('disabled');
					inp.value = "This text field is readonly!";
				}
				else {
					inp.setAttribute('disabled', 'disabled');
					inp.removeAttribute('readonly');
					inp.value = "This text field is disabled!";
				}
			});


			if (!ace.vars['touch']) {
				$('.chosen-select').chosen({ allow_single_deselect: true });
				
				$(window)
					.off('resize.chosen')
					.on('resize.chosen', function () {
						$('.chosen-select').each(function () {
							var $this = $(this);
							$this.next().css({ 'width': $this.parent().width() });
						})
					}).trigger('resize.chosen');
				//resize chosen on sidebar collapse/expand
				$(document).on('settings.ace.chosen', function (e, event_name, event_val) {
					if (event_name != 'sidebar_collapsed') return;
					$('.chosen-select').each(function () {
						var $this = $(this);
						$this.next().css({ 'width': $this.parent().width() });
					})
				});


				$('#chosen-multiple-style .btn').on('click', function (e) {
					var target = $(this).find('input[type=radio]');
					var which = parseInt(target.val());
					if (which == 2) $('#form-field-select-4').addClass('tag-input-style');
					else $('#form-field-select-4').removeClass('tag-input-style');
				});
			}


			$('[data-rel=tooltip]').tooltip({ container: 'body' });
			$('[data-rel=popover]').popover({ container: 'body' });

			$('textarea[class*=autosize]').autosize({ append: "\n" });
			$('textarea.limited').inputlimiter({
				remText: '%n character%s remaining...',
				limitText: 'max allowed : %n.'
			});

			$.mask.definitions['~'] = '[+-]';
			$('.input-mask-date').mask('99/99/9999');
			$('.input-mask-phone').mask('(999) 999-9999');
			$('.input-mask-eyescript').mask('~9.99 ~9.99 999');
			$(".input-mask-product").mask("a*-999-a999", { placeholder: " ", completed: function () { alert("You typed the following: " + this.val()); } });



			$("#input-size-slider").css('width', '200px').slider({
				value: 1,
				range: "min",
				min: 1,
				max: 8,
				step: 1,
				slide: function (event, ui) {
					var sizing = ['', 'input-sm', 'input-lg', 'input-mini', 'input-small', 'input-medium', 'input-large', 'input-xlarge', 'input-xxlarge'];
					var val = parseInt(ui.value);
					$('#form-field-4').attr('class', sizing[val]).val('.' + sizing[val]);
				}
			});

			$("#input-span-slider").slider({
				value: 1,
				range: "min",
				min: 1,
				max: 12,
				step: 1,
				slide: function (event, ui) {
					var val = parseInt(ui.value);
					$('#form-field-5').attr('class', 'col-xs-' + val).val('.col-xs-' + val);
				}
			});



			//"jQuery UI Slider"
			//range slider tooltip example
			$("#slider-range").css('height', '200px').slider({
				orientation: "vertical",
				range: true,
				min: 0,
				max: 100,
				values: [17, 67],
				slide: function (event, ui) {
					var val = ui.values[$(ui.handle).index() - 1] + "";

					if (!ui.handle.firstChild) {
						$("<div class='tooltip right in' style='display:none;left:16px;top:-6px;'><div class='tooltip-arrow'></div><div class='tooltip-inner'></div></div>")
							.prependTo(ui.handle);
					}
					$(ui.handle.firstChild).show().children().eq(1).text(val);
				}
			}).find('span.ui-slider-handle').on('blur', function () {
				$(this.firstChild).hide();
			});


			$("#slider-range-max").slider({
				range: "max",
				min: 1,
				max: 10,
				value: 2
			});

			$("#slider-eq > span").css({ width: '90%', 'float': 'left', margin: '15px' }).each(function () {
				// read initial values from markup and remove that
				var value = parseInt($(this).text(), 10);
				$(this).empty().slider({
					value: value,
					range: "min",
					animate: true

				});
			});

			$("#slider-eq > span.ui-slider-purple").slider('disable');//disable third item


			$('#id-input-file-1 , #id-input-file-2').ace_file_input({
				no_file: 'No File ...',
				btn_choose: 'Choose',
				btn_change: 'Change',
				droppable: false,
				onchange: null,
				thumbnail: false //| true | large
			});
			
			$('#id-input-file-3').ace_file_input({
				style: 'well',
				btn_choose: 'Drop files here or click to choose',
				btn_change: null,
				no_icon: 'ace-icon fa fa-cloud-upload',
				droppable: true,
				thumbnail: 'small'//large | fit

				,
				preview_error: function (filename, error_code) {

				}

			}).on('change', function () {

			});

			$('#id-file-format').removeAttr('checked').on('change', function () {
				var whitelist_ext, whitelist_mime;
				var btn_choose
				var no_icon
				if (this.checked) {
					btn_choose = "Drop images here or click to choose";
					no_icon = "ace-icon fa fa-picture-o";

					whitelist_ext = ["jpeg", "jpg", "png", "gif", "bmp"];
					whitelist_mime = ["image/jpg", "image/jpeg", "image/png", "image/gif", "image/bmp"];
				}
				else {
					btn_choose = "Drop files here or click to choose";
					no_icon = "ace-icon fa fa-cloud-upload";

					whitelist_ext = null;//all extensions are acceptable
					whitelist_mime = null;//all mimes are acceptable
				}
				var file_input = $('#id-input-file-3');
				file_input
					.ace_file_input('update_settings',
						{
							'btn_choose': btn_choose,
							'no_icon': no_icon,
							'allowExt': whitelist_ext,
							'allowMime': whitelist_mime
						})
				file_input.ace_file_input('reset_input');

				file_input
					.off('file.error.ace')
					.on('file.error.ace', function (e, info) {
					});

			});

			$('#spinner1').ace_spinner({ value: 0, min: 0, max: 200, step: 10, btn_up_class: 'btn-info', btn_down_class: 'btn-info' })
				.closest('.ace-spinner')
				.on('changed.fu.spinbox', function () {
					//alert($('#spinner1').val())
				});
			$('#spinner2').ace_spinner({ value: 0, min: 0, max: 10000, step: 100, touch_spinner: true, icon_up: 'ace-icon fa fa-caret-up bigger-110', icon_down: 'ace-icon fa fa-caret-down bigger-110' });
			$('#spinner3').ace_spinner({ value: 0, min: -100, max: 100, step: 10, on_sides: true, icon_up: 'ace-icon fa fa-plus bigger-110', icon_down: 'ace-icon fa fa-minus bigger-110', btn_up_class: 'btn-success', btn_down_class: 'btn-danger' });
			$('#spinner4').ace_spinner({ value: 0, min: -100, max: 100, step: 10, on_sides: true, icon_up: 'ace-icon fa fa-plus', icon_down: 'ace-icon fa fa-minus', btn_up_class: 'btn-purple', btn_down_class: 'btn-purple' });
			$('.date-picker').datepicker({
				autoclose: true,
				todayHighlight: true
			})
				//show datepicker when clicking on the icon
				.next().on(ace.click_event, function () {
					$(this).prev().focus();
				});

			//or change it into a date range picker
			$('.input-daterange').datepicker({ autoclose: true });

			$('input[name=date-range-picker]').daterangepicker({
				'applyClass': 'btn-sm btn-success',
				'cancelClass': 'btn-sm btn-default',
				locale: {
					applyLabel: 'Apply',
					cancelLabel: 'Cancel',
				}
			})
				.prev().on(ace.click_event, function () {
					$(this).next().focus();
				});


			$('#timepicker1').timepicker({
				minuteStep: 1,
				showSeconds: true,
				showMeridian: false
			}).next().on(ace.click_event, function () {
				$(this).prev().focus();
			});

			$('#date-timepicker1').datetimepicker().next().on(ace.click_event, function () {
				$(this).prev().focus();
			});


			$('#colorpicker1').colorpicker();

			$('#simple-colorpicker-1').ace_colorpicker();


			$(".knob").knob();


			var tag_input = $('#form-field-tags');
			try {
				tag_input.tag(
					{
						placeholder: tag_input.attr('placeholder'),

						source: ace.vars['US_STATES'],

					}
				)

				//programmatically add a new
				var $tag_obj = $('#form-field-tags').data('tag');
				$tag_obj.add('Programmatically Added');
			}
			catch (e) {

				tag_input.after('<textarea id="' + tag_input.attr('id') + '" name="' + tag_input.attr('name') + '" rows="3">' + tag_input.val() + '</textarea>').remove();

			}


			/////////
			$('#modal-form input[type=file]').ace_file_input({
				style: 'well',
				btn_choose: 'Drop files here or click to choose',
				btn_change: null,
				no_icon: 'ace-icon fa fa-cloud-upload',
				droppable: true,
				thumbnail: 'large'
			})

			$('#modal-form').on('shown.bs.modal', function () {
				if (!ace.vars['touch']) {
					$(this).find('.chosen-container').each(function () {
						$(this).find('a:first-child').css('width', '210px');
						$(this).find('.chosen-drop').css('width', '210px');
						$(this).find('.chosen-search input').css('width', '200px');
					});
				}
			})
			$(document).one('ajaxloadstart.page', function (e) {
				$('textarea[class*=autosize]').trigger('autosize.destroy');
				$('.limiterBox,.autosizejs').remove();
				$('.daterangepicker.dropdown-menu,.colorpicker.dropdown-menu,.bootstrap-datetimepicker-widget.dropdown-menu').remove();
			});

		});
	</script>