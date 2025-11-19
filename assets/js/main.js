// =================== KONFIGURASI API ===================
const API_CONFIG = {
  iotServer: '/smarthome/api/get_data.php',

  // API BMKG (Sidoarjo)
  bmkgAPI: 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=35.15.08.1006',

  refreshInterval: 3000
};

// =================== LOAD SENSOR ESP32 ===================
async function loadSensorData() {
  try {
    const res = await fetch(API_CONFIG.iotServer);
    const j = await res.json();

    if (j.sensor) {
      const s = j.sensor;

      // HTML Target
      const suhuEl = document.querySelector('#suhu .value span');
      const humEl = document.querySelector('#kelembapan .value span');
      const hujanEl = document.querySelector('#hujan .value span');
      const ldrEl = document.querySelector('#cahaya .value span');

      if (suhuEl) suhuEl.textContent = s.suhu ?? '--';
      if (humEl) humEl.textContent = s.kelembapan ?? '--';
      if (hujanEl) hujanEl.textContent = s.hujan ?? '--';
      if (ldrEl) ldrEl.textContent = s.ldr ?? '--';
    }
  } catch (e) {
    console.error("ERROR IOT:", e);
  }
}

// =================== LOAD CUACA BMKG ===================
async function loadBMKGWeather() {
  try {
    const response = await fetch(API_CONFIG.bmkgAPI);
    const data = await response.json();

    console.log("BMKG:", data);

    // Akses data
    const area = data.data[0].areas[0];
    const params = area.parameters;

    const weather = params.find(p => p.id === "weather")?.timerange[0]?.value[0] ?? 'N/A';
    const temperature = params.find(p => p.id === "t")?.timerange[0]?.value[0] ?? 'N/A';
    const humidity = params.find(p => p.id === "hu")?.timerange[0]?.value[0] ?? 'N/A';

    // Tampilkan ke dashboard
    document.getElementById('bmkg_weather').textContent = weather;
    document.getElementById('bmkg_temperature').textContent = temperature + "°C";
    document.getElementById('bmkg_humidity').textContent = humidity + "%";

  } catch (e) {
    console.error("BMKG ERROR:", e);
  }
}

// =================== LOOPING AUTO REFRESH ===================
setInterval(() => {
  loadSensorData();
  loadBMKGWeather();
}, API_CONFIG.refreshInterval);

// Load pertama
loadSensorData();
loadBMKGWeather();
