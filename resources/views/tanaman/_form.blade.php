@php
    $isEdit = isset($tanaman);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="mb-3">
                <label for="nama_tanaman" class="form-label fw-semibold">Nama Tanaman <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="nama_tanaman"
                    name="nama_tanaman"
                    value="{{ old('nama_tanaman', $tanaman->nama_tanaman ?? '') }}"
                    class="form-control @error('nama_tanaman') is-invalid @enderror"
                    placeholder="Contoh: Cabai Rawit"
                    maxlength="100"
                >
                @error('nama_tanaman')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="jenis" class="form-label fw-semibold">Jenis Tanaman <span class="text-danger">*</span></label>
                    <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                        <option value="">-- Pilih Jenis Tanaman --</option>
                        @foreach ($jenisList as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis', $tanaman->jenis ?? '') === $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="umur" class="form-label fw-semibold">Umur Tanaman <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input
                            type="number"
                            id="umur"
                            name="umur"
                            value="{{ old('umur', $tanaman->umur ?? '') }}"
                            class="form-control @error('umur') is-invalid @enderror"
                            placeholder="Contoh: 90"
                        >
                        <span class="input-group-text">hari</span>
                        @error('umur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="lokasi_penanaman" class="form-label fw-semibold">Lokasi Penanaman <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="lokasi_penanaman"
                    name="lokasi_penanaman"
                    value="{{ old('lokasi_penanaman', $tanaman->lokasi_penanaman ?? '') }}"
                    class="form-control @error('lokasi_penanaman') is-invalid @enderror"
                    placeholder="Contoh: Bedengan A1 / Greenhouse 1"
                    maxlength="100"
                >
                @error('lokasi_penanaman')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="jenis_perawatan" class="form-label fw-semibold">Jenis Perawatan <span class="text-danger">*</span></label>
                <textarea
                    id="jenis_perawatan"
                    name="jenis_perawatan"
                    rows="3"
                    class="form-control @error('jenis_perawatan') is-invalid @enderror"
                    placeholder="Contoh: Siram pagi & sore, pupuk NPK tiap 2 minggu"
                    maxlength="255"
                >{{ old('jenis_perawatan', $tanaman->jenis_perawatan ?? '') }}</textarea>
                @error('jenis_perawatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-lg-4">
            <label for="gambar" class="form-label fw-semibold">
                Gambar Tanaman @if (! $isEdit)<span class="text-danger">*</span>@endif
            </label>

            <div class="preview-box mb-3" id="previewBox">
                @if ($isEdit && $tanaman->gambar)
                    <img src="{{ $tanaman->gambar_url }}" alt="{{ $tanaman->nama_tanaman }}" id="previewImg">
                @else
                    <div class="text-center text-secondary p-3" id="previewPlaceholder">
                        <i class="bi bi-image fs-1 d-block mb-1"></i>
                        <small>Pratinjau gambar muncul di sini</small>
                    </div>
                    <img src="" alt="Pratinjau gambar" id="previewImg" class="d-none">
                @endif
            </div>

            <input
                type="file"
                id="gambar"
                name="gambar"
                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                class="form-control @error('gambar') is-invalid @enderror"
            >
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-text mt-2">
                Format JPG, JPEG, atau PNG (maksimal 2 MB).
                @if ($isEdit)
                    <br><strong>Catatan:</strong> Kosongkan jika tidak ingin mengganti gambar.
                @endif
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-forest px-4">
            <i class="bi bi-save me-1"></i> {{ $submitLabel }}
        </button>
        <a href="{{ route('tanaman.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</form>

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('gambar');
            const img = document.getElementById('previewImg');
            const placeholder = document.getElementById('previewPlaceholder');

            if (!input || !img) {
                return;
            }

            input.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    img.classList.remove('d-none');
                    if (placeholder) {
                        placeholder.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endpush
