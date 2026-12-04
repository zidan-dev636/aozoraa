<div class="row">
	<div class="col-12">
		<div class="page-title-box">
			<div class="page-title-right">
				<ol class="breadcrumb m-0">

				</ol>
			</div>
			<h4 class="page-title"><?= $title ?></h4>
		</div>
	</div>
</div>
<!-- end page title -->

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<form action="<?= base_url("admin/anime/video/edit/$row->id/$rws->id") ?>" method="post">
					<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
						<li class="nav-item">
							<a href="#genereal" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
								<i class="uil-puzzle-piece d-md-none d-block"></i>
								<span class="d-none d-md-block">Genereal</span>
							</a>
						</li>
						<li class="nav-item">
							<a href="#videos" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
								<i class="uil-video d-md-none d-block"></i>
								<span class="d-none d-md-block">Videos</span>
							</a>
						</li>
						<li class="nav-item">
							<a href="#downloads" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
								<i class="uil-down-arrow d-md-none d-block"></i>
								<span class="d-none d-md-block">Downloads</span>
							</a>
						</li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane show active" id="genereal">
							<input type="hidden" id="av_id" value="<?= $row->id ?>" name="id_anime">
							<div class="mb-3">
								<label for="simpleinput" class="form-label">Video For</label>
								<input type="text" id="av_title" name="title" value="<?= $row->title ?>" class="form-control" disabled>
							</div>
							<div class="mb-3">
								<label for="example-select" class="form-label">Type</label>
								<select class="form-select" name="type" id="av_type" onchange="typeav()">
									<option <?= ($rws->type == 'series') ? "selected" : "" ?> value="series">Series</option>
									<option <?= ($rws->type == 'movie') ? "selected" : "" ?> value="movie">Movie</option>
								</select>
							</div>
							<div class="mb-3" id="series">
								<label for="simpleinput" class="form-label">Episode</label>
								<input type="number" name="series" value="<?= $rws->eps ?>" class="form-control">
							</div>
						</div>
						<div class="tab-pane" id="videos">
                            <div class="alert alert-info py-2">
                                <strong>DoodStream:</strong> paste the embed URL (/e/...) or iframe code from your DoodStream File Manager. Standard /d/ links are converted to /e/ for known DoodStream domains. Use the actual embed link for protected files. Other streaming hosts remain supported.
                                <a href="https://doodstream.com/" target="_blank" rel="noopener noreferrer">Open DoodStream</a>
                            </div>
							<div class="d-flex justify-content-end mb-2">
								<a href="javascript:void(0)" class="btn btn-success btn-sm" id="add_videos"><i class="uil-plus"></i> Add More</a>
							</div>
							<div id="dynamic_videos">
                                <?php foreach (explode('{{==}}', (string) $rws->video) as $index => $entry) : ?>
                                    <div class="mb-3" id="videos<?= $index + 1 ?>">
                                        <label class="form-label">Server <?= $index + 1 ?> <?php if ($index > 0) : ?><a class="remove_videos" id="<?= $index + 1 ?>" href="javascript:void(0)"><i class="uil-trash-alt"></i></a><?php endif ?></label>
                                        <textarea name="videos[]" class="form-control" placeholder="DoodStream embed URL or iframe"><?= html_escape($entry) ?></textarea>
                                    </div>
                                <?php endforeach ?>
                            </div>
						</div>
						<div class="tab-pane" id="downloads">
							<div class="d-flex justify-content-end mb-2">
								<a href="javascript:void(0)" class="btn btn-success btn-sm" id="add_downloads"><i class="uil-plus"></i> Add More</a>
							</div>
							<div id="dynamic_downloads">
                                <?php foreach (explode('{{==}}', (string) $rws->download) as $index => $entry) : ?>
                                    <div class="mb-3" id="downloads<?= $index + 1 ?>">
                                        <label class="form-label">Server <?= $index + 1 ?> <?php if ($index > 0) : ?><a class="remove_downloads" id="<?= $index + 1 ?>" href="javascript:void(0)"><i class="uil-trash-alt"></i></a><?php endif ?></label>
                                        <textarea name="downloads[]" class="form-control" placeholder="Download URL"><?= html_escape($entry) ?></textarea>
                                    </div>
                                <?php endforeach ?>
                            </div>
						</div>
					</div>
					<div class="d-flex justify-content-end">
						<button type="submit" name="btn" value="eps" class="btn btn-success">Update</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<script src="<?= _backEnd() ?>js/vendor.min.js"></script>
<script src="<?= _backEnd() ?>js/app.min.js"></script>

<script>
	var loadFile = function(event) {
		var output = document.getElementById('output');
		output.src = URL.createObjectURL(event.target.files[0]);
	};

	maxLength = $('.max-length')
	maxLength.wrap('<div class="position-relative"></div>').select2({
		dropdownAutoWidth: true,
		width: '100%',
		maximumSelectionLength: false,
		dropdownParent: maxLength.parent(),
		placeholder: ''
	});

	function typeav() {
		var ty = $("#av_type").val()
		var tys = $("#series")
        var isSeries = ty === 'series';
        tys.toggle(isSeries);
        tys.find('input[name="series"]').prop('disabled', !isSeries).prop('required', isSeries).attr('min', 1).attr('step', 1);
	}
	$(document).ready(function() {
        typeav();
		var i = <?= count(explode('{{==}}', (string) $rws->video)) ?>;
		var ii = <?= count(explode('{{==}}', (string) $rws->download)) ?>;
		$('#add_videos').click(function() {
			i++;
			$('#dynamic_videos').append('<div class="mb-3" id="videos' + i + '"><label class="form-label">Server ' + i + ' <a class="remove_videos" id="' + i + '" href="javascript:void(0)"><i class="uil-trash-alt"></i></a></label><textarea name="videos[]" class="form-control" placeholder="DoodStream embed URL or iframe"></textarea></div>');
		});
		$(document).on('click', '.remove_videos', function() {
			var button_id = $(this).attr("id");
			$('#videos' + button_id + '').remove();
		});

		$('#add_downloads').click(function() {
			ii++;
			$('#dynamic_downloads').append('<div class="mb-3" id="downloads' + ii + '"><label class="form-label">Server ' + ii + ' <a class="remove_downloads" id="' + ii + '" href="javascript:void(0)"><i class="uil-trash-alt"></i></a></label><textarea name="downloads[]" class="form-control" placeholder="embed"></textarea></div>');
		});

		$(document).on('click', '.remove_downloads', function() {
			var button_id = $(this).attr("id");
			$('#downloads' + button_id + '').remove();
		});

	});
</script>