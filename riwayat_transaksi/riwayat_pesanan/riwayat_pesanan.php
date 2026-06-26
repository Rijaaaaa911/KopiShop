<div class="card">
   <div class="card-title card-flex">
      <div class="card-col">
         <h2>Daftar Transaksi - Pesanan</h2>
      </div>
   </div>

   <div class="card-body">
      <div class="tabel-kontainer">
         <table class="tabel-transaksi">
            <thead>
               <tr>
                  <th class="sticky">No</th>
                  <th class="sticky">Nama Pelanggan</th>
                  <th class="sticky">No. Telp</th>
                  <th class="sticky">Alamat</th>
                  <th class="sticky">Item_Paket</th>
                  <th class="sticky">Jenis_Paket</th>
                  <th class="sticky">Berat (Kg)</th>
                  <th class="sticky">Tanggal Masuk</th>
                  <th class="sticky">Tanggal Keluar</th>
                  <th class="sticky">Keterangan</th>

               </tr>
            </thead>

            <tbody>
               <?php
               if (!empty($query_pesanan)) :
                  $no = 1;
                  foreach ($query_pesanan as $pesanan) :
               ?>
                     <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($pesanan['nama_pelanggan']); ?></td>
                        <td><?= htmlspecialchars($pesanan['no_telp']); ?></td>
                        <td><?= htmlspecialchars($pesanan['alamat']);  ?></td>
                        <td><?= htmlspecialchars($pesanan['paket']); ?></td>
                        <td><?= htmlspecialchars($pesanan['jenis_paket']); ?></td>
                        <td><?= htmlspecialchars($pesanan['berat']); ?></td>
                        <td><?= htmlspecialchars($pesanan['tgl_masuk']); ?></td>
                        <td><?= htmlspecialchars($pesanan['tgl_keluar']); ?></td>
                        <td><?= htmlspecialchars($pesanan['keterangan']); ?></td>
                        <td style="text-align:center;">
                           
                        </td>
                     </tr>
               <?php
                  endforeach;
               else :
               ?>
                  <tr>
                     <td colspan="10" style="text-align:center;">Belum ada data pesanan.</td>
                  </tr>
               <?php endif; ?>
            </tbody>
         </table>
      </div>
   </div>
</div>
