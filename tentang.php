<?php include "header2.php"; ?>
<!-- Awal Page -->
<div class="container">
    <!-- Awal baris -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" style="background:#4A4A4A">
                <div class="panel-body">
                    <center><h2 style="text-muted"><b>TENTANG RESTO NUSANTARA LUXE</b></h2></center>
                    <img src="images/nusantaraluxe.jpeg" class="img-thumbnail img-responsive" alt="Institut Teknologi dan Bisnis Indonesia">
                    <p>
                        <center><h3><b>Visi Nusantara Luxe : </b></h3></center>
                       <h4> Nusantara Luxe memiliki Visi menjadi restoran Indonesia premium terkemuka yang diakui secara global, sebagai destinasi utama untuk menikmati kekayaan kuliner Nusantara dengan sentuhan modern dan layanan berkelas dunia.</h4>
                    </p><br>
                    <p>
                        <center><h3><b>Misi Nusantara Luxe :</b></h3></center>
                        <ul>
                            <li>Mengangkat Warisan Kuliner: Menyajikan hidangan otentik dari seluruh Nusantara yang dikurasi dan disempurnakan dengan teknik modern, menggunakan bahan baku lokal berkualitas tinggi.</li>
                            <li>Menciptakan Pengalaman Luxe: Menyediakan suasana bersantap yang elegan, nyaman, dan berkesan, didukung oleh layanan yang personal dan profesional.</li>
                            <li>Inovasi dan Kualitas: Terus berinovasi dalam menu dan presentasi, sambil menjaga standar kualitas tertinggi dalam setiap hidangan yang disajikan.</li>
                            <li>Menjalin Kemitraan: Membangun hubungan yang erat dan interaktif dengan pelanggan melalui platform digital untuk meningkatkan loyalitas dan kepuasan.</li>
                        </ul><br>
                       <center><h3><p><b>Mengapa Nusantara Luxe?</b></p></h3></center>
                       <p><h4>Selamat datang di Resto Nusantara Luxe, sebuah perayaan rasa yang mewah dan otentik. Kami hadir dari kecintaan mendalam pada kekayaan gastronomi Indonesia, menyajikannya dalam kemasan yang elegan dan modern.<br><br>
                        Nusantara Luxe bukan sekadar tempat bersantap; ini adalah perjalanan epik melintasi kepulauan rasa. Setiap hidangan yang kami sajikan adalah karya seni yang menceritakan kisah warisan budaya, dari bumbu rahasia yang diwariskan turun-temurun hingga teknik memasak modern yang presisi.<br><br><br>
                        <center><i><b><u>"Kami percaya bahwa makanan Indonesia layak mendapatkan panggung yang paling mewah. Di sinilah tradisi bertemu kemewahan."</u></i></b></h4></p></center>
                    </p><br>
                    <p>
                        <center><h3><b>Komitmen Kami:</b></h3></center>
                        <ul>
                            <li>Rasa Otentik, Penyajian Eksklusif: Kami menggunakan rempah dan bahan segar terbaik dari berbagai daerah di Indonesia, diolah oleh para chef berpengalaman menjadi hidangan yang memanjakan mata dan lidah.</li>
                            <li>Suasana Berkelas: Desain interior kami menggabungkan elemen tradisional Indonesia dengan estetika kontemporer, menciptakan suasana yang ideal untuk jamuan bisnis, perayaan keluarga, atau makan malam romantis.</li>
                            <li>Layanan Digital Cepat: Kami memahami nilai waktu Anda. Melalui website dan aplikasi kami, Anda dapat dengan mudah melihat menu, melakukan reservasi meja real-time, dan menikmati kemudahan pembayaran e-wallet, memastikan pengalaman Anda mulus sejak Anda memutuskan untuk berkunjung.</li>
                        </ul><br><br>
                     <center><p><h4><b><i>Kami mengundang Anda untuk merasakan kemewahan sejati dari Indonesia di Resto Nusantara Luxe.</i></b></h4><p></center>   
                    </p>
                </div>
            </div>
            </div>
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                <h2 class="text-muted"><span class="glyphicon glyphicon-list"></span> Data Karyawan</h2>
                    <table class="table table-bordered table-hover" id="data-table">
                        
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Umur</th>
                            <th>Sebagai</th>
                            <th>Alamat</th>
                        </tr>
                        </thead>

                        <?php
                        include "konek.php";
                        $sql=$koneksi->query("select * from karyawan");

                        while($row= $sql->fetch_assoc()){
                        ?>

                        <tr>
                            <td><?php echo $row['id']?></td>
                            <td><?php echo $row['nama']?></td>
                            <td><?php echo $row['umur']?></td>
                            <td><?php echo $row['jabatan']?></td>
                            <td><?php echo $row['alamat']?></td>
                        </tr>
                        <?php } ?>
                        </table>
                </div>
      </div>
                        </div>
        </div><!-- Akhir Kolom Pertama -->
        
       

<?php include "footer.php"; ?>
