<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- 1. Wadah Render 3D JavaScript (Three.js) -->
    <div id="webgl-container"></div>

    <!-- 2. Empat Tombol Melayang Saat Kamera Berjalan -->
    <div class="menu-lorong" id="menuLorong">
        <h1>PERPUSTAKAAN DIGITAL</h1>
        <p>Klik salah satu menu untuk menghentikan kamera & membuka buku data</p>

        <div class="grid-tombol-awal">
            <button type="button" class="btn-lorong" onclick="fokusKeBuku('kategori')">📁 Kategori</button>
            <button type="button" class="btn-lorong" onclick="fokusKeBuku('penerbit')">🏢 Penerbit</button>
            <button type="button" class="btn-lorong" onclick="fokusKeBuku('buku')">📚 Buku</button>
            <button type="button" class="btn-lorong btn-tambah-awal" onclick="fokusKeBuku('tambah')">➕ Tambah Data</button>
        </div>
    </div>

    <!-- 3. Buku 3D Terbuka Menampilkan 3 Tabel & Form -->
    <div class="book-stage">
        <div class="book" id="mainBook">

            <!-- SAMPUL & HALAMAN KIRI BUKU -->
            <div class="front-cover">
                <div class="cover-outside">BUKU PERPUSTAKAAN</div>

                <div class="left-page">
                    <div class="book-header">
                        <h2 id="judulBukuAktif">Data Perpustakaan</h2>
                    </div>

                    <!-- TABEL 1: KATEGORI -->
                    <div class="kotak-tabel" id="box-kategori">
                        <div class="judul-tabel-bar">
                            <h3>1. Tabel Kategori</h3>
                            <button type="button" class="btn-mini-tambah" onclick="fokusInput('input-kategori')">+ Tambah</button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kategoris ?? [] as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td>
                                        <form action="{{ route('kategori.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-hapus">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" style="text-align:center;">Kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- TABEL 2: PENERBIT -->
                    <div class="kotak-tabel" id="box-penerbit">
                        <div class="judul-tabel-bar">
                            <h3>2. Tabel Penerbit</h3>
                            <button type="button" class="btn-mini-tambah" onclick="fokusInput('input-penerbit')">+ Tambah</button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Penerbit</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penerbits ?? [] as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $p->nama_penerbit }}</td>
                                    <td>
                                        <form action="{{ url('/penerbit/' . $p->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" style="text-align:center;">Kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- HALAMAN KANAN BUKU -->
            <div class="right-page">
                <div class="book-header">
                    <h2>Koleksi & Kelola Data</h2>
                    <button type="button" class="btn-kembali" onclick="lanjutJalan()">✕ Tutup & Jalan Lagi</button>
                </div>
            @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 8px; border-radius: 6px; font-size: 12px; margin-bottom: 10px;">
                <ul style="margin-left: 16px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
                </ul>
            </div>
            @endif
                <!-- TABEL 3: DAFTAR BUKU -->
                <div class="kotak-tabel" id="box-buku">
                    <div class="judul-tabel-bar">
                        <h3>3. Tabel Buku</h3>
                        <button type="button" class="btn-mini-tambah" onclick="fokusInput('input-buku')">+ Tambah</button>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Penerbit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukus ?? [] as $index => $b)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $b->judul }}</td>
                                <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                                <td>{{ $b->penerbit->nama_penerbit ?? '-' }}</td>
                                <td>
                                    <form action="{{ url('/buku/' . $b->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="text-align:center;">Kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- FORM TAMBAH DATA -->
                <div class="form-box" id="box-tambah">
                    <h4>➕ Form Tambah Data Baru</h4>

                    <!-- Tambah Kategori -->
                    <form action="{{ route('kategori.store') }}" method="POST" class="form-row">
                        @csrf
                        <input type="text" id="input-kategori" name="nama_kategori" placeholder="Nama kategori baru..." required>
                        <button type="submit" class="btn-simpan">+ Kategori</button>
                    </form>

                    <!-- Tambah Penerbit -->
                    <form action="{{ url('/penerbit') }}" method="POST" class="form-row">
                        @csrf
                        <input type="text" id="input-penerbit" name="nama_penerbit" placeholder="Nama penerbit baru..." required>
                        <button type="submit" class="btn-simpan">+ Penerbit</button>
                    </form>

                    <!-- Tambah Buku -->
                    <form action="{{ url('/buku') }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <input type="text" id="input-buku" name="judul" placeholder="Judul buku baru..." required>
                        </div>
                        <div class="form-row">
                            <select name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris ?? [] as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <select name="penerbit_id" required>
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach($penerbits ?? [] as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-simpan">+ Buku</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- 4. Library Three.js untuk Render Lorong 3D Realistis -->
    <!-- 4. Import Three.js Module Lokal -->
<script type="module">
    import * as THREE from "{{ asset('js/three.module.js') }}";
        // ==========================================
    // INISIALISASI DUNIA 3D PERPUSTAKAAN (THREE.JS)
    // ==========================================
    const container = document.getElementById('webgl-container');
    const menuLorong = document.getElementById('menuLorong');
    const mainBook = document.getElementById('mainBook');
    const judulBukuAktif = document.getElementById('judulBukuAktif');

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x140c07, 0.045);

    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.set(0, 1.7, 5);

    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    const ambientLight = new THREE.AmbientLight(0xffedd5, 0.55);
    scene.add(ambientLight);

    // Lantai & Langit-langit Lorong
    const floorGeo = new THREE.PlaneGeometry(12, 120);
    const floor = new THREE.Mesh(floorGeo, new THREE.MeshStandardMaterial({ color: 0x3e2723, roughness: 0.7 }));
    floor.rotation.x = -Math.PI / 2;
    scene.add(floor);

    const ceiling = new THREE.Mesh(floorGeo, new THREE.MeshStandardMaterial({ color: 0x1e110a }));
    ceiling.rotation.x = Math.PI / 2;
    ceiling.position.y = 4.2;
    scene.add(ceiling);

    const woodMat = new THREE.MeshStandardMaterial({ color: 0x4a2511, roughness: 0.6 });
    const bookMaterials = [
        new THREE.MeshStandardMaterial({ color: 0x991b1b }),
        new THREE.MeshStandardMaterial({ color: 0x1e3a8a }),
        new THREE.MeshStandardMaterial({ color: 0x065f46 }),
        new THREE.MeshStandardMaterial({ color: 0xb45309 }),
        new THREE.MeshStandardMaterial({ color: 0x4c1d95 })
    ];

    function buatRakBuku(xPos, zPos, hadapKanan) {
        const rakGroup = new THREE.Group();
        const backPanel = new THREE.Mesh(new THREE.BoxGeometry(0.1, 3.6, 3.2), woodMat);
        rakGroup.add(backPanel);

        for (let tingkat = 0; tingkat < 5; tingkat++) {
            const yPapan = -1.5 + tingkat * 0.75;
            const papan = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.06, 3.2), woodMat);
            papan.position.set(hadapKanan ? 0.22 : -0.22, yPapan, 0);
            rakGroup.add(papan);

            if (tingkat < 4) {
                let zCursor = -1.45;
                while (zCursor < 1.4) {
                    const tebal = 0.07 + Math.random() * 0.06;
                    const tinggi = 0.45 + Math.random() * 0.18;
                    const buku3D = new THREE.Mesh(
                        new THREE.BoxGeometry(0.36, tinggi, tebal),
                        bookMaterials[Math.floor(Math.random() * bookMaterials.length)]
                    );
                    buku3D.position.set(hadapKanan ? 0.22 : -0.22, yPapan + 0.03 + tinggi / 2, zCursor + tebal / 2);
                    rakGroup.add(buku3D);
                    zCursor += tebal + 0.015;
                }
            }
        }
        rakGroup.position.set(xPos, 1.8, zPos);
        scene.add(rakGroup);
        return rakGroup;
    }

    const semuaRak = [];
    const semuaLampu = [];
    const jumlahSegmen = 14;
    const jarakSegmen = 3.5;

    for (let i = 0; i < jumlahSegmen; i++) {
        const zPos = 4 - i * jarakSegmen;
        semuaRak.push(buatRakBuku(-2.6, zPos, true));
        semuaRak.push(buatRakBuku(2.6, zPos, false));

        if (i % 2 === 0) {
            const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.12, 12, 12), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
            bulb.position.set(0, 3.9, zPos);
            scene.add(bulb);

            const pLight = new THREE.PointLight(0xffb74d, 1.2, 11);
            pLight.position.set(0, 3.6, zPos);
            scene.add(pLight);
            semuaLampu.push({ bulb, pLight });
        }
    }

    let isPaused = false;
    let walkTime = 0;

    function animate3D() {
        requestAnimationFrame(animate3D);
        if (!isPaused) {
            const speed = 0.035;
            walkTime += 0.05;
            camera.position.y = 1.7 + Math.sin(walkTime) * 0.025;
            camera.position.x = Math.cos(walkTime * 0.5) * 0.03;

            const batasDepan = 7.5;
            const panjangTotal = jumlahSegmen * jarakSegmen;

            semuaRak.forEach(rak => {
                rak.position.z += speed;
                if (rak.position.z > batasDepan) rak.position.z -= panjangTotal;
            });

            semuaLampu.forEach(item => {
                item.bulb.position.z += speed;
                item.pLight.position.z += speed;
                if (item.bulb.position.z > batasDepan) {
                    item.bulb.position.z -= panjangTotal;
                    item.pLight.position.z -= panjangTotal;
                }
            });
        }
        renderer.render(scene, camera);
    }
    animate3D();

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

     window.fokusKeBuku = function(pilihan) {
        // Hapus isPaused = true agar latar belakang tetap berjalan sambil nge-blur
        container.classList.add('paused');
        menuLorong.classList.add('sembunyi');
        mainBook.classList.add('zoom-terbuka');

        document.querySelectorAll('.kotak-tabel, .form-box').forEach(el => el.classList.remove('sorot-tabel'));

        const namaJudul = {
            'kategori': 'Buku: Data Kategori',
            'penerbit': 'Buku: Data Penerbit',
            'buku': 'Buku: Koleksi Buku',
            'tambah': 'Buku: Tambah Data Baru'
        };
        judulBukuAktif.innerText = namaJudul[pilihan] || 'Data Perpustakaan';

        const targetBox = document.getElementById('box-' + pilihan);
        if (targetBox) {
            targetBox.classList.add('sorot-tabel');
        }
    };

    window.lanjutJalan = function() {
        mainBook.classList.remove('zoom-terbuka');
        setTimeout(() => {
            container.classList.remove('paused');
            menuLorong.classList.remove('sembunyi');
        }, 400);
    };

    @if(session('buka_buku'))
        setTimeout(() => {
            window.fokusKeBuku("{{ session('buka_buku') }}");
        }, 100);
    @endif

</script>



