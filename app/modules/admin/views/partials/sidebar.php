<div class="flex-shrink-0 p-3 ">
	<ul class="list-unstyled ps-0">
		<?php
		$aMenu = getMenu();
		$menu = isset($menu) ? $menu : 'modules';
		if (isset($aMenu) && is_array($aMenu) && !empty($aMenu)) {
			foreach ($aMenu as $data) {
				$aChildMenu = $data->aModules;
				if (isset($aChildMenu) && is_array($aChildMenu) && !empty($aChildMenu)) {
					$collapse = '';
					if ($menu == $data->selected_id) {
						$collapse = 'show';
					}
		?>
					<li class="mb-1 active">
						<button class="text-white btn btn-toggle align-items-center rounded" style="font-size: 15px;" data-bs-toggle="collapse" data-bs-target="#sub-item-<?php echo $data->group_id; ?>" aria-expanded="<?php echo $collapse ? 'true' : 'false'; ?>">
							<?php echo $data->title; ?> <i class="bi bi-chevron-down ms-auto"></i>
						</button>
						<div class="collapse <?php echo $collapse; ?>" id="sub-item-<?php echo $data->group_id; ?>">
							<ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
								<?php
								foreach ($aChildMenu as $data1) {
								?>
									<li class="pb-2">
										<a href="<?php echo base_url() ?><?php echo $data1->url; ?>/" class="link-dark rounded">
											<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> <?php echo $data1->display_name; ?>
										</a>
									</li>
								<?php
								}
								?>
							</ul>
						</div>
					</li>
		<?php
				}
			}
		}
		?>

		<?php if (isSuperadmin()) {

			
		?>
			<li class="border-top my-3"></li>
			<li class="mb-1">
				<button class="text-white btn btn-toggle mb-2 align-items-center rounded collapsed" style="font-size: 15px;" data-bs-toggle="collapse" data-bs-target="#sub-item-superadmin" aria-expanded="false">
					Super Admin <i class="bi bi-gear"></i>
				</button>
				<div class="collapse show" id="sub-item-superadmin">
					<ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>superadmin/">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> System Settings
							</a>
						</li>
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>superadmin/category">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> Category Master
							</a>
						</li>
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>superadmin/factory_reset">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> Factory Reset
							</a>
						</li>
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>admin_user/" title="Manage Admin Users">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> Users
							</a>
						</li>
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>superadmin/modules/" title="Manage modules">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> Modules
							</a>
						</li>
						<li class="pb-2">
							<a class="" href="<?php echo base_url() ?>superadmin/message_template/" title="Manage message Template">
								<i class="bi bi-circle side-icon" style="background: white !important; border-radius: 44px; font-size: 9px;"></i> Message Templates
							</a>
						</li>
					</ul>
				</div>
			</li>
		<?php } ?>
	</ul>
</div>

<style>
	.btn-toggle-nav a {
		color: white !important;
	}
</style>