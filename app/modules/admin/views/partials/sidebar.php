<ul class="nav menu admin-sidebar pt-3">
	<?php
	$menu = $menu ? $menu : 'modules';
	$aMenu = getMenu();
	if (isset($aMenu) && is_array($aMenu) && !empty($aMenu)) {
		foreach ($aMenu as $data) {
			$aChildMenu = $data->aModules;
			if (isset($aChildMenu) && is_array($aChildMenu) && !empty($aChildMenu)) {
	?>
				<li class="parent <?php get_active($data->selected_id, $menu) ?>">
					<?php
					$collapse = '';
					if ($menu == $data->selected_id) {
						$collapse = 'show';
					}
					?>
					<a data-toggle="collapse" href="#sub-item-<?php echo $data->group_id; ?>">
						<span class="<?php echo $data->icon; ?>"></span>&nbsp;<?php echo $data->title; ?>
						<span data-toggle="collapse" href="#sub-item-<?php echo $data->group_id; ?>" class="icon float-end bi bi-plus"></span>
					</a>
					<ul class="children collapse <?php echo $collapse; ?>" id="sub-item-<?php echo $data->group_id; ?>">
						<?php
						foreach ($aChildMenu as $data1) {
						?>
							<li>
								<a href="<?php echo base_url() ?><?php echo $data1->url; ?>/">
									<span class="<?php echo $data1->icon; ?>"></span>&nbsp;<?php echo $data1->display_name; ?>
								</a>
							</li>
						<?php }
						?>
					</ul>
				</li>
	<?php
			}
		}
	}
	?>

	<?php if (isSuperadmin()) { ?>
		<li class="parent <?php get_active("config", $menu) ?>">
			<?php
			$collapse = '';
			if ($menu == 'config') {
				$collapse = 'show';
			}
			?>
			<a data-toggle="collapse" href="#sub-item-superadmin" id="superadmin-link">
				<span class="bi bi-gear"></span>&nbsp;Super Admin<span class="icon float-end bi bi-plus"></span>
			</a>
			<ul class="children collapse <?php echo $collapse; ?>" id="sub-item-superadmin">
				<li>
					<a class="" href="<?php echo base_url() ?>superadmin/">
						<span class="bi bi-th"></span>&nbsp;System Settings
					</a>
				</li>
				<li>
					<a class="" href="<?php echo base_url() ?>superadmin/category">
						<span class="bi bi-th"></span>&nbsp;Category Master
					</a>
				</li>
				<li>
					<a class="" href="<?php echo base_url() ?>superadmin/factory_reset">
						<span class="bi bi-th"></span>&nbsp;Factory Reset
					</a>
				</li>

				<li>
					<a class="" href="<?php echo base_url() ?>admin_user/" title="Manage Admin Users">
						<span class="bi bi-th"></span>&nbsp;Users
					</a>
				</li>
				<li>
					<a class="" href="<?php echo base_url() ?>superadmin/modules/" title="Manage modules">
						<span class="bi bi-th"></span>&nbsp;Modules
					</a>
				</li>
				<li>
					<a class="" href="<?php echo base_url() ?>superadmin/message_template/" title="Manage message Template">
						<span class="bi bi-th"></span>&nbsp;Message Templates
					</a>
				</li>
			</ul>
		</li>
	<?php } ?>
</ul>
<script>
	$(document).ready(function() {
		// Show/hide module section
		$('.parent > a').click(function() {
			$(this).siblings('.children').collapse('toggle');
			// Hide super admin section when module section is clicked
			$('#sub-item-superadmin').collapse('hide');
		});

		// Show/hide super admin section
		$('#superadmin-link').click(function() {
			$(this).siblings('.children').collapse('toggle');
			// Hide module section when super admin section is clicked
			$('.children.collapse').collapse('hide');
		});
	});
</script>