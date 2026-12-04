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
				<form action="" method="POST" enctype="multipart/form-data">
					<div class="d-flex justify-content-end mb-3">
						<button class="btn btn-primary mx-1" type="submit">Update</button>
					</div>
					<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
						<li class="nav-item">
							<a href="#general" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
								<i class="uil-home d-md-none d-block"></i>
								<span class="d-none d-md-block">General</span>
							</a>
						</li>
						<li class="nav-item">
							<a href="#seo" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 ">
								<i class="uil-arrow-growth d-md-none d-block"></i>
								<span class="d-none d-md-block">SEO</span>
							</a>
						</li>
					</ul>

					<div class="tab-content">
						<div class="tab-pane show active" id="general">
							<div class="row">
								<div class="col-xl-8">
									<div class="mb-3">
										<label class="form-label">Title</label>
										<input type="text" class="form-control" name="title" placeholder="Judul Film / Serial" value="<?= $row->title ?>" required>
									</div>
									<div class="mb-3">
										<label for="example-select" class="form-label">Kategori Film</label>
										<select class="form-select" id="example-select" name="type" required>
											<?php foreach ($type as $type) : ?>
												<option <?= ($row->type == $type->id) ? "selected" : "" ?> value="<?= $type->id ?>"><?= $type->title ?></option>
											<?php endforeach ?>
										</select>
									</div>
									<div class="mb-3">
										<label class="form-label">Genre</label>
										<select class="max-length select2 form-control select2-multiple" name="genre[]" data-toggle="select2" multiple="multiple" data-placeholder="Choose ...">
											<?php
											$gen = explode(',', $row->genre);
											foreach ($genre as $genre) :
												$c = "";
												foreach ($gen as $gens) {
													if ($genre->seo_slug == $gens) {
														$c = "selected";
													}
												}
											?>
												<option value="<?= $genre->seo_slug ?>" <?= $c ?>><?= $genre->title ?></option>
											<?php endforeach ?>
										</select>
									</div>
									<div class="row">
										<div class="col-12 col-xl-6 col-lg-6">
											<div class="mb-3">
												<label class="form-label">Status</label>
												<select class="form-select" id="example-select" name="status" required>
													<option value="selesai" <?= ($row->status == "selesai") ? "selected" : "" ?>>Selesai Tayang</option>
													<option value="sedang" <?= ($row->status == "sedang") ? "selected" : "" ?>>Sedang Tayang</option>
													<option value="segera" <?= ($row->status == "segera") ? "selected" : "" ?>>Segera Tayang</option>
												</select>
											</div>
										</div>
										<div class="col-12 col-xl-6 col-lg-6">
											<div class="mb-3">
												<label class="form-label">Trailer</label>
												<input type="text" class="form-control" name="trailer" value="<?= $row->trailer ?>" placeholder="Embed Code Youtube">
												<small>youtube.com/watch?v=<span class="text-danger">F-Cm-bmdLEY</span></small>
											</div>
										</div>
									</div>

								</div>
								<div class="col">
									<div class="mb-1" align="center">
										<label for="formFile" class="form-label">Preview</label>
										<div class="d-flex justify-content-center">
											<div class="card mb-0" style="width: 160px;">
												<img id="output" class="shadow card-img" src="<?= _storage("thumbnails/$row->thumb") ?>" width="100%" alt="">
											</div>
										</div>
										<small>225x319</small>
									</div>
									<div class="mb-3">
										<label for="formFile" class="form-label">Thumbnail</label>
										<input class="form-control" name="thumb" accept="image/*" onchange="loadFile(event)" type="file" id="formFile">
									</div>
								</div>
							</div>
							<div class="mb-3">
								<label class="form-label">Description</label>
								<textarea name="description" class="form-control" rows="10"><?= $row->description ?></textarea>
							</div>
						</div>
						<div class="tab-pane" id="seo">
							<div class="mb-3">
								<label class="form-label">Seo Slug</label>
								<input type="text" class="form-control" name="seo_slug" placeholder="Slug" value="<?= $row->seo_slug ?>" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Seo Keywords</label>
								<input type="text" class="form-control" name="seo_keywords" placeholder="Keywords" value="<?= $row->seo_keywords ?>">
							</div>
							<div class="mb-3">
								<label class="form-label">Seo Description</label>
								<textarea name="seo_description" class="form-control" rows="10"><?= $row->seo_description ?></textarea>
							</div>
						</div>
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
		if (!event.target.files[0]) return;
		var url = URL.createObjectURL(event.target.files[0]);
		output.onload = function() { URL.revokeObjectURL(url); };
		output.src = url;
	};

	maxLength = $('.max-length')
	maxLength.wrap('<div class="position-relative"></div>').select2({
		dropdownAutoWidth: true,
		width: '100%',
		maximumSelectionLength: false,
		dropdownParent: maxLength.parent(),
		placeholder: ''
	});
</script>

<script>
(function () {
    const input = document.getElementById('formFile');
    const form = input.form;
    const preview = document.getElementById('output');
    const note = document.createElement('small');
    note.className = 'd-block mt-2 text-muted';
    note.setAttribute('role', 'status');
    input.insertAdjacentElement('afterend', note);
    note.textContent = 'Poster besar dikompresi otomatis sebelum dikirim.';
    let busy = false;
    const target = 500000;
    async function compress(file) {
        if (file.size <= target && /^(image\/jpeg|image\/png|image\/gif|image\/webp)$/.test(file.type)) return file;
        const url = URL.createObjectURL(file);
        try {
            const img = new Image();
            await new Promise((resolve, reject) => { img.onload = resolve; img.onerror = reject; img.src = url; });
            const canvas = document.createElement('canvas');
            let scale = Math.min(1, 1200 / Math.max(img.naturalWidth, img.naturalHeight));
            for (let i = 0; i < 8; i++) {
                canvas.width = Math.max(1, Math.round(img.naturalWidth * scale));
                canvas.height = Math.max(1, Math.round(img.naturalHeight * scale));
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                for (const quality of [0.85, 0.7, 0.5]) {
                    const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
                    if (blob && blob.size <= target) return new File([blob], 'poster.jpg', {type: 'image/jpeg'});
                }
                scale *= 0.7;
            }
            throw new Error('Poster tidak dapat dikompresi. Pilih gambar lain.');
        } finally { URL.revokeObjectURL(url); }
    }
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (busy) return;
        busy = true;
        const buttons = Array.from(form.querySelectorAll('button[type="submit"]'));
        const oldDisabled = buttons.map(b => b.disabled);
        buttons.forEach(b => b.disabled = true);
        input.disabled = true;
        try {
            const original = input.files[0];
            if (original) {
                note.textContent = 'Memeriksa dan mengompresi poster...';
                const file = await compress(original);
                if (file !== original) {
                    const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
                    const url = URL.createObjectURL(file);
                    preview.onload = () => URL.revokeObjectURL(url);
                    preview.src = url;
                }
                note.textContent = 'Ukuran poster: ' + Math.ceil(file.size / 1024) + ' KB.';
            }
            input.disabled = false;
            let bytes = 0;
            const encoder = new TextEncoder();
            for (const [key, value] of new FormData(form)) {
                bytes += 512 + encoder.encode(key).length + (typeof value === 'string' ? encoder.encode(value).length : value.size + encoder.encode(value.name).length);
            }
            if (bytes > 2500000) throw new Error('Total data terlalu besar. Kurangi ukuran poster atau isi deskripsi.');
            if (!form.reportValidity()) return;
            HTMLFormElement.prototype.submit.call(form);
        } catch (error) {
            note.textContent = 'Upload dibatalkan: ' + (error.message || 'Gambar tidak dapat diproses.');
            alert(note.textContent);
        } finally {
            input.disabled = false;
            buttons.forEach((b, i) => b.disabled = oldDisabled[i]);
            busy = false;
        }
    });
})();
</script>
