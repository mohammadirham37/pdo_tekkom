<?php
require_once 'navbar.php';
$stats = [
	'Mahasiswa Aktif' => 1248,
	'Dosen' => 86,
	'Mata Kuliah' => 54,
	'Kelas Berjalan' => 32,
];

$jadwalHariIni = [
	['waktu' => '08:00 - 09:40', 'mata_kuliah' => 'Algoritma dan Pemrograman', 'kelas' => 'TI-2A', 'ruang' => 'Lab Komputer 1'],
	['waktu' => '10:00 - 11:40', 'mata_kuliah' => 'Basis Data', 'kelas' => 'TI-3B', 'ruang' => 'Ruang 204'],
	['waktu' => '13:00 - 14:40', 'mata_kuliah' => 'Jaringan Komputer', 'kelas' => 'TI-4A', 'ruang' => 'Ruang 301'],
];

$pengumuman = [
	'Pengisian KRS dibuka mulai 12 Agustus 2024.',
	'Batas akhir pembayaran UKT semester ganjil pada 20 Agustus 2024.',
	'Ujian Tengah Semester dimulai 23 September 2024.',
];
?>

	<div class="container">
		<div class="header">
			<h1>Dashboard Data SIA</h1>
			<p>Ringkasan informasi akademik untuk pemantauan data kampus secara cepat dan terstruktur.</p>
		</div>

		<div class="grid">
			<?php foreach ($stats as $label => $value): ?>
				<div class="card">
					<div class="stat-title"><?= htmlspecialchars($label) ?></div>
					<div class="stat-value"><?= number_format($value) ?></div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="content-grid">
			<div class="card">
				<h2 class="section-title">Jadwal Kuliah Hari Ini</h2>
				<table>
					<thead>
						<tr>
							<th>Waktu</th>
							<th>Mata Kuliah</th>
							<th>Kelas</th>
							<th>Ruang</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($jadwalHariIni as $item): ?>
							<tr>
								<td><?= htmlspecialchars($item['waktu']) ?></td>
								<td><?= htmlspecialchars($item['mata_kuliah']) ?></td>
								<td><span class="badge"><?= htmlspecialchars($item['kelas']) ?></span></td>
								<td><?= htmlspecialchars($item['ruang']) ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<div class="card">
				<h2 class="section-title">Pengumuman Akademik</h2>
				<ul class="announcement-list">
					<?php foreach ($pengumuman as $item): ?>
						<li><?= htmlspecialchars($item) ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>

<?php require_once 'footer.php'; ?>
