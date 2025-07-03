<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Diskusi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    .backgroundHome{
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding-top: 80px;
      margin: 0px;
    }
    .box-produk {
      background: #FFFFFF;
      display: grid;
      grid-template-columns: 1fr 4fr ;
      column-gap: 16px;
      max-width: 1000px;
      width: 100%;
      background-color: white;
      padding-top: 30px;
      margin: 0 auto; 

      border-width: 1px;
      border-style: solid;
      border-radius: 10px;
    }
    .box-diskusi{
      display: flex;
      justify-content: center;
      align-items: center;
      max-width: 1000px;
      width: 100%;
      border-width: 1px;
      border-style: solid;
      margin: 0 auto;
      padding-top: 10px;
    }
    .tampilan-produk{
      align-items: center;
      justify-content: center;
      display: flex;
      width: 100%;
      max-width: 500px;
      display: flex;
    }
    .pembatas-hijau {
      height: 5px;
      background-color: #016839;
      max-width: 1000px;
      width: 100%;
      align-items: center;
      justify-content: center;
      display: flex;
      margin: 0 auto; 
    }
    .diskusi-container {
      display: column;
      justify-content: center;
      align-items: center;
      max-width: 1000px;
      width: 100%;
      border-width: 1px;
      border-style: solid;
      padding: 20px;
      padding-top: 10px;
  }

  .diskusi-title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    border-bottom: 4px solid #016839;
    padding-bottom: 5px;
    margin-bottom: 16px;
  }

  .diskusi-box {
    background-color: #fff;
    border-radius: 4px;
    padding: 16px;
  }

  .komentar {
    margin-bottom: 16px;
  }

  .user-info {
    display: flex;
    align-items: center;
    font-size: 14px;
    font-weight: bold;
  }

  .user-info .avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    margin-right: 8px;
  }

  .komentar-text {
    margin-left: 32px;
    font-size: 14px;
    margin-top: 4px;
  }

  .balasan {
    margin-left: 32px;
    margin-top: 8px;
  }

  .form-komentar {
    display: flex;
    justify-content: space-between;
    margin-top: 16px;
  }

  .input-komentar {
    flex: 1;
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-right: 8px;
  }

  .btn-kirim {
    background-color: #016839;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
  }
  </style>
</head>

<body >
  @include('navbar')
  <div class="backgroundHome" >
    <div class="box-produk">
      <div class="tampilan-produk">
        <img src="{{ asset('images/jaketBayi.png') }}" alt="jaket-Bayi" class="img-fluid mb-4" style="width: 100px; height: 100px;">
      </div>
      <div>
        <p style="font-size: 24px; font-weight: bold;">Jaket Bayi</p>
        <p style="font-size: 20px; font-weight: bold; color: #016839;">Rp 200.00</p>
      </div>
    </div>
    <div class="box-diskusi" style="margin-top: 20px;">
      <p style="font-weight: bold; font-size: 20px;">Diskusi</p>
    </div>
    <div class="pembatas-hijau"></div>
    <div class="diskusi-container">
      <div class="diskusi-box">
        <div class="komentar">
          <div class="user-info">
            <img src="{{ asset('images/profile.png') }}" class="avatar">
            <strong>Refo</strong> ● Nov 2024
          </div>
          <p class="komentar-text">Jaketnya terbuat dari bahan apa kak?</p>

          <div class="balasan">
            <div class="user-info">
              <img src="{{ asset('images/profile.png') }}" class="avatar">
              <strong>CS (Painem)</strong> ● Nov 2024
            </div>
            <p class="komentar-text">Terbuat dari katun ya kakak</p>
          </div>
        </div>

        <hr class="pembatas">

        <div class="komentar">
          <div class="user-info">
            <img src="{{ asset('images/profile.png') }}" class="avatar">
            <strong>Refa</strong> ● Nov 2024
          </div>
          <p class="komentar-text">Sehat ga ibu suryati?</p>
        </div>
      </div>

      <form class="form-komentar">
        <input type="text" placeholder="Tulis pertanyaanmu....." class="input-komentar">
        <button type="submit" class="btn-kirim">
          <i class="fa-solid fa-paper-plane"></i>
        </button>
      </form>
    </div>
  </div>
</body>
</html>