@extends('layouts.mail')

@section('content')

<style>
.email-container {
  min-height: calc(100vh - 106px);
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: white;
  margin-left: auto;
  margin-right: auto;
}

.email-wrapper {
  max-width: 1280px;
  text-align: center;
}

.content-padding {
  padding: 28px 20px;
}

.content-inner {
  width: 240px;
  margin: 8px auto 0;
}

@media (min-width: 1024px) {
  .content-inner {
    width: 448px;
  }
}

.main-title {
  font-size: 20px;
  line-height: 28px;
  font-weight: 600;
}

.greeting-section {
  margin-top: 16px;
}

.greeting-title {
  font-size: 18px;
  line-height: 28px;
  font-weight: 600;
  text-align: left;
}

.response-text {
  text-align: left;
  margin-top: 8px;
  margin-bottom: 16px;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 4px;
  text-align: left;
}

@media (min-width: 1024px) {
  .info-grid {
    grid-template-columns: 1fr 1fr;
  }
}

.info-item {
  list-style: none;
  appearance: none;
}

.info-label {
  font-size: 14px;
  font-weight: 500;
}

.info-value {
  margin-top: 2px;
}

.card-container {
  background-color: white;
  border: 1px solid #EEE;
  box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
  border-radius: 16px;
  padding: 28px 20px;
}

.logo-section {
  margin-bottom: 16px;
}

.logo-image {
  max-width: 192px;
  margin-left: auto;
  margin-right: auto;
}

.service-title {
  font-size: 20px;
  line-height: 28px;
  font-weight: 500;
}

.resi-label {
  color: #627084;
  font-size: 14px;
  line-height: 20px;
  font-weight: 400;
  margin-bottom: 12px;
}

.resi-container {
  display: flex;
  align-items: center;
  gap: 12px;
  background-color: white;
  border: 1px solid #EEE;
  backdrop-filter: blur(4px);
  border-radius: 8px;
  padding: 8px 16px;
  margin-bottom: 16px;
}

.resi-input {
  flex: 1;
  background-color: transparent;
  color: black;
  font-size: 20px;
  line-height: 28px;
  font-weight: 500;
  text-align: center;
  outline: none;
  border: none;
  cursor: text;
  user-select: all;
}

.resi-input:focus {
  outline: none;
}

.info-box {
  display: flex;
  gap: 12px;
  border-radius: 10px;
  border: 1px solid #BEDBFF;
  background-color: #EFF6FF;
  padding: 15px 17px;
  width: auto;
  margin-left: auto;
  margin-right: auto;
}

.info-icon {
  width: 20px;
  height: 20px;
  flex-shrink: 0;
  margin-top: 2px;
}

.info-text {
  font-size: 14px;
  line-height: 20px;
  font-weight: 400;
  color: #364153;
  line-height: 1.625;
  text-align: left;
}
</style>

<section class="email-container">
  <div class="email-wrapper">
    <div class="content-padding">
      <div class="content-inner">
        <h1 class="main-title">Pengajuan Kredit Anda Telah Diterima</h1>

        <div class="greeting-section">
          <h2 class="greeting-title">Yth. {{ $application->maker['personal_data']['name'] ?? 'Nasabah' }}</h2>
          <p class="response-text">
            Silahkan datang ke kantor cabang yang anda ajukan untuk melakukan proses lanjutan terkait pelayanan ini.
          </p>

          <ul class="info-grid">
            <li class="info-item">
              <h3 class="info-label">Tujuan Pengajuan Kredit :</h3>
              <p class="info-value">{{ $application->maker['credit_data']['purposes'] ?? '-' }}</p>
            </li>
            <li class="info-item">
              <h3 class="info-label">Jumlah Pengajuan Kredit :</h3>
              <p class="info-value">Rp {{ number_format($application->maker['credit_data']['amount'] ?? 0, 0, ',', '.') }}</p>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <div class="card-container">
      <div class="content-inner">
        <div class="logo-section">
          <img src="https://www.banklampung.co.id/assets/img/logo-bank-color.svg" alt="" class="logo-image">
          <h1 class="service-title">Layanan Bank Lampung</h1>
        </div>

        <p class="resi-label">Nomor Resi Pengajuan Kredit</p>

        <div class="resi-container">
          <input
            type="text"
            id="resiNumber"
            value="{{ $application->resi_number }}"
            readonly
            class="resi-input"
          >
        </div>

        <div class="info-box">
          <svg class="info-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none">
            <g clip-path="url(#clip0_info)">
              <path d="M10.0001 18.3337C14.6025 18.3337 18.3334 14.6027 18.3334 10.0003C18.3334 5.39795 14.6025 1.66699 10.0001 1.66699C5.39771 1.66699 1.66675 5.39795 1.66675 10.0003C1.66675 14.6027 5.39771 18.3337 10.0001 18.3337Z" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 6.66699V10.0003" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M10 13.333H10.0083" stroke="#155DFC" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <defs>
              <clipPath id="clip0_info">
                <rect width="20" height="20" fill="white"/>
              </clipPath>
            </defs>
          </svg>
          <p class="info-text">
            Simpan nomor resi ini dengan baik. Anda dapat menggunakannya untuk melacak status layanan Anda.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
