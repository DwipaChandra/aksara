
    <section id="rotating-bookshelf" class="rotating-bookshelf" aria-label="Rak buku 3D">
        <div id="bookshelf-data" data-categories='@json($bookshelfCategories)' data-login-url="{{ route('login') }}" hidden></div>
        <div class="bookshelf-layout">
            <div class="bookshelf-stage-wrap" id="bookshelf-stage-wrap">
                <div class="bookshelf-heading">
                    <p>Koleksi Aksara</p>
                    <h2>Jelajahi rak buku</h2>
                </div>
                <canvas id="bookshelf-canvas" class="bookshelf-canvas" tabindex="0" role="img" aria-label="Rak buku 3D yang dapat diputar"></canvas>
                <div id="bookshelf-empty" class="bookshelf-empty" hidden>
                    <p>Belum ada buku terbit untuk ditampilkan.<br>Rak akan terisi saat katalog tersedia.</p>
                </div>
            </div>
        </div>
        <dialog id="bookshelf-book-dialog" class="bookshelf-dialog" aria-labelledby="bookshelf-title">
            <button id="bookshelf-dialog-close" class="bookshelf-dialog-close" type="button" aria-label="Tutup detail buku">&times;</button>
            <div class="bookshelf-dialog-body">
                <img id="bookshelf-cover" class="bookshelf-cover" alt="Sampul buku terpilih">
                <div id="bookshelf-detail-content" class="bookshelf-detail-content" aria-live="polite">
                    <div>
                        <span id="bookshelf-category" class="bookshelf-book-category"></span>
                        <span id="bookshelf-rating" class="bookshelf-rating">Belum dinilai</span>
                    </div>
                    <h3 id="bookshelf-title"></h3>
                    <p id="bookshelf-author" class="bookshelf-author"></p>
                    <p id="bookshelf-synopsis" class="bookshelf-synopsis"></p>
                    <div class="bookshelf-actions">
                        <a id="bookshelf-read" class="bookshelf-action" href="{{ route('login') }}">Baca Sekarang</a>
                        <button id="bookshelf-save" class="bookshelf-action bookshelf-action-secondary" type="button">+ Simpan ke Koleksi</button>
                        <p id="bookshelf-save-status" class="bookshelf-save-status" role="status" aria-live="polite"></p>
                    </div>
                </div>
            </div>
        </dialog>
        <script type="module" src="{{ asset('assets/js/rotating-bookshelf.js') }}"></script>
    </section>

