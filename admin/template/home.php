 <!--sidebar end-->

 <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
 <!--main content start-->
 <style>
     .item1 {
         grid-area: header;
     }

     .item2 {
         grid-area: menu;
     }

     .item3 {
         grid-area: main;
     }

     /* .item4 { grid-area: right; } */
     .item5 {
         grid-area: footer;
     }

     .grid-container {
         display: grid;
         grid-template-areas:
             'header header header header header header'
             'menu main main main right right'
             'menu footer footer footer footer footer';
         /* grid-gap: 10px; */
         /* background-color: #2196F3; */
         padding: 0px;
     }

     .grid-container>div {
         /* background-color: rgba(255, 255, 255, 0.8); */
         text-align: center;
         padding: 20px 0;
         font-size: 30px;
     }

     .img {
         width: 10px;
         height: 10px;
         /* object-fit: cover; */
     }
 </style>

 <!-- ISI KONTEN -->
 <section id="main-content">
     <section class="wrapper">
         <div class="grid-container">
             <div class="item1">
                 <h2><b>DINAS SOSIAL KABUPATEN KARAWANG</h2>
                 <hr>
             </div>


             <div class="item2 col-md-3">
                 <img class="img-responsive" src="assets/img/krw.png" alt="" style="width: 100%" />
             </div>
             <div class="col-md-9">
                 <div class="item3">
                     <p style="text-align: justify; font-size:14px; ">Dinas Sosial Kabupaten Karawang merupakan unsur pelaksana pemerintah bidang sosial yang menjadi kewenangan daerah dan bertugas membantu Bupati melaksanakan urusan pemerintahan dibidang sosial yang menjadi kewenangan daerah dan tugas pembantuan yang diberikan kepada kabupaten berdasarkan Peraturan Bupati karawang Nomor 54 Tahun 2014 tentang Rincian Tugas, Fungsi dan Tata kerja Dinas Sosial Kabupaten Karawang. Pada dasarnya pelayanan sosial merupakan kegiatan atau bagian program pemerintah yang memberikan jasa kepada masyarakat untuk membantu dalam mewujudkan tujuan dan menyelesaikan permasalahan yang mencangkup kemiskinan dan keterlantaran. Pernyataan ini ditegaskan dalam UUD 1945, dalam pasal 34 ayat (1) UUD 1945 yang menyebutkan bahwa “Fakir Miskin dan anak-anak yang terlantar dipelihara oleh Negara”. Hal tersebut menjelaskan bahwa kemiskinan dan keterlantaran adalah sebuah masalah serius yang harus ditangani oleh Negara yang dalam hal ini dilimpahkan pada pemerintah daerah di bidang sosial. Mengenai keterlantaran, Dinas Sosial dibantu oleh organisasi sosial dan lembaga swasta yang dikontrol langsung oleh pemerintah, sudah berupaya dengan baik untuk menangani orang terlantar. Adapun upaya yang dilakukan oleh pemerintah yaitu dengan dibentuknya program pendataan Penyandang Masalah Kesejahteraan Sosial (PMKS) yang didalamnya ada 26 kategori PMKS dan salah satunya yaitu membahas tentang keterlantaran. Dalam Dinas Sosial sendiri penanganan orang terlantar dibidangi oleh Bidang Perlindungan Jaminan Sosial yang memiliki tugas untuk melayani dan menyajikan data orang terlantar yang kemudian dilakukan perivikasi dan ditindak lanjuti dengan dilakukanya proses rehabilitasi di Panti Sosial, dan juga pengembalian ke tempat asal atau tempat tujuan. Adapun kriteria yang termasuk orang terlantar dan ditangani oleh Dinas Sosial Kabupaten Karawang yaitu Balita Terlantar, Anak terlantar, Lanjut Usia terlantar dan Orang Dalam Ganguan Jiwa (ODGJ).</p>
                 </div>
             </div>
         </div>


     </section>
 </section>