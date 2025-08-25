
<div class="content-page">
	<div class="content">

		<div class="container-fluid">

			<div class="row">
				<div class="col-sm-12">
					<div class="card">
						<div class="card-body">

							<?php

							$query = "SELECT * FROM sign_up_clients ORDER BY signup_clnt_id DESC";
							$result = mysqli_query($con, $query);
							?>

							<table id="example" class="table table-striped" border="1" cellpadding="10" cellspacing="0">
								<thead>
									<tr>
										<th>ID</th>
										<th>Name</th>
										<th>Phone</th>
										<th>Email</th>
										<th>State</th>
										<th>Address</th>
										<th>Zip Code</th>
										<th>Created Date</th>
									</tr>
								</thead>
								<tbody>
									<?php while ($row = mysqli_fetch_assoc($result)): ?>
										<tr>
											<td><?= $row['signup_clnt_id'] ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_name']) ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_phone']) ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_email']) ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_state']) ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_address']) ?></td>
											<td><?= htmlspecialchars($row['signup_clnt_zip_code']) ?></td>
											<td><?= $row['signup_clnt_created_date'] ?></td>
										</tr>
									<?php endwhile; ?>
								</tbody>
							</table>


						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>