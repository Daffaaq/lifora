 <?php
    // session_start();
    // require_once __DIR__ . '/../../helper/guard.php';
    // if (!isAuthenticated()) {
    //     header('Location: /LTC-System/login.php');
    //     exit();
    // }

    include __DIR__ . '../../layouts/head.php';
    include __DIR__ . '../../layouts/sidebar.php';
    include __DIR__ . '../../layouts/header.php';
    ?>
 <section class="hero">
     <h2>Selamat datang, Admin 👋</h2>
     <p>Ringkasan aktivitas hari ini (data contoh).</p>
 </section>
 <section class="cards" id="cards"></section>
 <section class="grid-2">
     <div class="card">
         <h3>Output per Hari (pcs)</h3>
         <div class="bars" id="bars"></div>
     </div>
     <div class="card">
         <h3>Status Mesin</h3>
         <div class="donut">
             <div><b>72%</b><small>Running</small></div>
         </div>
         <div class="legend"><span style="color:var(--ok)">● Running</span><b>36</b></div>
         <div class="legend"><span style="color:var(--warn)">● Idle</span><b>9</b></div>
         <div class="legend"><span style="color:var(--bad)">● Down</span><b>5</b></div>
     </div>
 </section>
 <section class="card">
     <h3>Aktivitas Terbaru</h3>
     <div class="table-wrap">
         <table>
             <thead>
                 <tr>
                     <th>Kode</th>
                     <th>Pekerjaan</th>
                     <th>PIC</th>
                     <th>Status</th>
                 </tr>
             </thead>
             <tbody id="rows"></tbody>
         </table>
     </div>
 </section>

 <?php include __DIR__ . '../../layouts/footer.php'; ?>