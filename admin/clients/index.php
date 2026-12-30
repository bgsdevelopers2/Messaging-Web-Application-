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
		<h3 class="card-title">List of Clients</h3>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<table class="table table-bordered table-striped">
				<colgroup>
					<col width="10%">
					<col width="10%">
					<col width="15%">
					<col width="20%">
					<col width="20%">
					<col width="15%">
					<col width="10%">
				</colgroup>
				<thead>
					<tr>
						<th>#</th>
						<th>Avatar</th>
						<th>Code</th>
						<th>Name</th>
						<th>Email</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
					$qry = $conn->prepared(
						"SELECT *, (lastname || ', ' || firstname || ' ' || COALESCE(middlename, '')) AS name
						 FROM client_list
						 WHERE delete_flag = 0
						 ORDER BY lastname ASC, firstname ASC"
					);
					while ($qry && ($row = $qry->fetch_assoc())):
					?>
					<tr>
						<td class="text-center"><?= $i++; ?></td>
						<td class="text-center"><img src="<?= e(validate_image($row['avatar'])) ?>" class="img-avatar img-thumbnail p-0 border-2" alt="client_avatar"></td>
						<td><?= e($row['code']) ?></td>
						<td><?= e(ucwords(trim((string)$row['name']))) ?></td>
						<td><?= e($row['email']) ?></td>
						<td class="text-center">
							<?php if ((int)$row['status'] === 1): ?>
								<span class="badge badge-primary px-3 rounded-pill">Active</span>
							<?php else: ?>
								<span class="badge badge-danger px-3 rounded-pill">Inactive</span>
							<?php endif; ?>
						</td>
						<td align="center">
							<button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
								Action
								<span class="sr-only">Toggle Dropdown</span>
							</button>
							<div class="dropdown-menu" role="menu">
								<a class="dropdown-item" href="?page=clients/manage_client&id=<?= (int)$row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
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
			_conf("Are you sure to delete this client permanently?", "delete_client", [$(this).attr('data-id')]);
		});
		$('.table').dataTable();
	});
	function delete_client($id){
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Users.php?f=delete_client",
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
