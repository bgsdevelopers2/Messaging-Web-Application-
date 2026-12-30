<?php if ($_settings->chk_flashdata('success')): ?>
<script>
	$(function(){ alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success'); });
</script>
<?php endif; ?>
<style>
    .img-avatar{
        width:45px;
        height:45px;
        object-fit:cover;
        object-position:center center;
        border-radius:100%;
    }
</style>
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">List of System Users</h3>
		<div class="card-tools">
			<a href="?page=user/manage_user" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span> Create New</a>
		</div>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<table class="table table-bordered table-striped">
				<colgroup>
					<col width="10%">
					<col width="15%">
					<col width="25%">
					<col width="25%">
					<col width="15%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>#</th>
						<th>Avatar</th>
						<th>Name</th>
						<th>Username</th>
						<th>Type</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$qry = $conn->prepared(
						"SELECT *, (firstname || ' ' || lastname) AS name FROM users WHERE id != 1 AND id != ? AND type IN (1, 2) ORDER BY firstname ASC, lastname ASC",
						[current_user_id()]
					);
					while ($qry && ($row = $qry->fetch_assoc())):
					?>
					<tr>
						<td class="text-center"><?= $i++; ?></td>
						<td class="text-center"><img src="<?= e(validate_image($row['avatar'])) ?>" class="img-avatar img-thumbnail p-0 border-2" alt="user_avatar"></td>
						<td><?= e(ucwords($row['name'])) ?></td>
						<td><p class="m-0 truncate-1"><?= e($row['username']) ?></p></td>
						<td><?= ((int)$row['type'] === 1) ? 'Administrator' : 'Staff' ?></td>
						<td align="center">
							<button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
								Action
								<span class="sr-only">Toggle Dropdown</span>
							</button>
							<div class="dropdown-menu" role="menu">
								<a class="dropdown-item" href="?page=user/manage_user&id=<?= (int)$row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?= (int)$row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
							</div>
						</td>
					</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this User permanently?", "delete_user", [$(this).attr('data-id')]);
		});
		$('.table').dataTable();
	});
	function delete_user($id){
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Users.php?f=delete",
			method: "POST",
			data: {id: $id},
			dataType: "json",
			error: function(){
				alert_toast("An error occurred.", 'error');
				end_loader();
			},
			success: function(resp){
				if (typeof resp === 'object' && resp.status === 'success') {
					location.reload();
				} else {
					alert_toast((resp && resp.msg) ? resp.msg : "An error occurred.", 'error');
					end_loader();
				}
			}
		});
	}
</script>
