<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Home Dashboard AI</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      max-width: 1600px;
      margin: 0 auto;
    }

    header {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px 30px;
      margin-bottom: 30px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: white;
      font-size: 2.5em;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .time {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.9em;
      margin-top: 8px;
      font-weight: 400;
    }

    .ai-status {
      background: rgba(46, 213, 115, 0.2);
      border: 2px solid #2ed573;
      color: white;
      padding: 10px 20px;
      border-radius: 15px;
      margin-top: 15px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 0.9em;
      animation: pulse-ai 2s ease-in-out infinite;
    }

    @keyframes pulse-ai {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, #667eea, #764ba2);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .card-title {
      font-size: 1.1em;
      color: #333;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5em;
    }

    .icon.temp { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .icon.humid { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon.light { background: linear-gradient(135deg, #fad961 0%, #f76b1c 100%); }
    .icon.rain { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
    .icon.nfc { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }

    .value {
      font-size: 3em;
      font-weight: 700;
      color: #667eea;
      margin: 15px 0;
      display: flex;
      align-items: baseline;
      gap: 5px;
    }

    .unit {
      font-size: 0.4em;
      color: #999;
      font-weight: 500;
    }

    .status {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 0.85em;
      font-weight: 500;
      background: #e8f5e9;
      color: #2e7d32;
    }

    .status.warning { background: #fff3e0; color: #f57c00; }
    .status.danger { background: #ffebee; color: #c62828; }

    .ai-prediction {
      background: rgba(102, 126, 234, 0.1);
      border-radius: 20px;
      padding: 30px;
      margin-bottom: 30px;
      border: 2px solid rgba(102, 126, 234, 0.3);
    }

    .ai-prediction h2 {
      color: white;
      font-size: 1.8em;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .prediction-content {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      padding: 25px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .prediction-item {
      padding: 15px;
      border-left: 4px solid #667eea;
    }

    .prediction-item h3 {
      color: #667eea;
      font-size: 1em;
      margin-bottom: 10px;
    }

    .prediction-item p {
      color: #555;
      font-size: 0.95em;
      line-height: 1.6;
    }

    .servo-control {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      margin-bottom: 30px;
    }

    .servo-control h2 {
      color: #333;
      margin-bottom: 25px;
      font-size: 1.5em;
    }

    .servo-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .servo-item {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 15px;
      padding: 25px;
      color: white;
    }

    .servo-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .servo-name {
      font-size: 1.3em;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .servo-status-badge {
      background: rgba(255, 255, 255, 0.2);
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 0.85em;
    }

    .servo-status-badge.open { background: #2ed573; }
    .servo-status-badge.closed { background: #ff4757; }
    .servo-status-badge.auto { background: #ffa502; }

    .servo-controls {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }

    .servo-btn {
      flex: 1;
      padding: 12px;
      border: 2px solid white;
      background: transparent;
      color: white;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .servo-btn:hover {
      background: white;
      color: #667eea;
    }

    .servo-btn.active {
      background: white;
      color: #667eea;
    }

    .device-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .device {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 25px;
      border-radius: 15px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      border: none;
      font-size: 1em;
    }

    .device:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .device.off {
      background: #e0e0e0;
      color: #666;
    }

    .device-icon {
      font-size: 2em;
      margin-bottom: 10px;
    }

    .device-name {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .device-status {
      font-size: 0.85em;
      opacity: 0.9;
    }

    .weather-info {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 20px;
      margin-top: 15px;
      backdrop-filter: blur(10px);
    }

    .weather-info h3 {
      color: white;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .weather-data {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    .weather-item {
      background: rgba(255, 255, 255, 0.1);
      padding: 10px;
      border-radius: 10px;
      color: white;
      font-size: 0.9em;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.6; }
    }

    .loading { animation: pulse 2s ease-in-out infinite; }

    @media (max-width: 768px) {
      h1 { font-size: 1.8em; }
      .grid { grid-template-columns: 1fr; }
      .value { font-size: 2.5em; }
      .prediction-content { grid-template-columns: 1fr; }
      .servo-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>
        <span>🏠</span>
        Smart Home Dashboard AI
      </h1>
      <div class="time" id="currentTime">Loading...</div>
      <div class="ai-status">
        <span>🤖</span>
        <span id="aiStatus">AI System Active - Monitoring Weather Patterns</span>
      </div>
    </header>

    <!-- AI Prediction Section -->
    <div class="ai-prediction">
      <h2>🧠 Prediksi Cuaca AI (BMKG Integration)</h2>
      <div class="prediction-content">
        <div class="prediction-item">
          <h3>📊 Analisis Saat Ini</h3>
          <p id="currentAnalysis">Menganalisis data sensor dan BMKG...</p>
        </div>
        <div class="prediction-item">
          <h3>🌦️ Prediksi Cuaca</h3>
          <p id="weatherPrediction">Memuat prediksi cuaca...</p>
        </div>
        <div class="prediction-item">
          <h3>⚙️ Rekomendasi Sistem</h3>
          <p id="systemRecommendation">Menghitung rekomendasi...</p>
        </div>
        <div class="prediction-item">
          <h3>⏰ Aksi Otomatis</h3>
          <p id="autoAction">Standby untuk aksi otomatis...</p>
        </div>
      </div>

      <div class="weather-info">
        <h3>🌍 Data BMKG Real-time</h3>
        <div class="weather-data">
          <div class="weather-item">
            <strong>Cuaca:</strong> <span id="bmkgWeather">-</span>
          </div>
          <div class="weather-item">
            <strong>Suhu:</strong> <span id="bmkgTemp">-</span>°C
          </div>
          <div class="weather-item">
            <strong>Kelembapan:</strong> <span id="bmkgHumidity">-</span>%
          </div>
          <div class="weather-item">
            <strong>Hujan:</strong> <span id="bmkgRain">-</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Servo Control Section -->
    <div class="servo-control">
      <h2>🎛️ Kontrol Servo Otomatis</h2>
      <div class="servo-grid">
        <div class="servo-item">
          <div class="servo-header">
            <div class="servo-name">
              <span>🚪</span>
              Servo Pintu
            </div>
            <div class="servo-status-badge" id="servoPintuBadge">AUTO</div>
          </div>
          <p style="opacity: 0.9; margin-bottom: 15px;">Status: <strong id="servoPintuStatus">Tertutup</strong></p>
          <div class="servo-controls">
            <button class="servo-btn" onclick="controlServo('pintu', 'buka')">Buka</button>
            <button class="servo-btn active" onclick="controlServo('pintu', 'auto')">Auto</button>
            <button class="servo-btn" onclick="controlServo('pintu', 'tutup')">Tutup</button>
          </div>
        </div>

        <div class="servo-item">
          <div class="servo-header">
            <div class="servo-name">
              <span>👕</span>
              Servo Jemuran
            </div>
            <div class="servo-status-badge auto" id="servoJemuranBadge">AUTO</div>
          </div>
          <p style="opacity: 0.9; margin-bottom: 15px;">Status: <strong id="servoJemuranStatus">Terbuka</strong></p>
          <div class="servo-controls">
            <button class="servo-btn" onclick="controlServo('jemuran', 'buka')">Buka</button>
            <button class="servo-btn active" onclick="controlServo('jemuran', 'auto')">Auto</button>
            <button class="servo-btn" onclick="controlServo('jemuran', 'tutup')">Tutup</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Sensor Data Section -->
    <div class="grid">
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="icon temp">🌡️</div>
            Suhu DHT22
          </div>
        </div>
        <div class="value loading" id="suhu">
          <span>--</span>
          <span class="unit">°C</span>
        </div>
        <span class="status" id="suhuStatus">Normal</span>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="icon humid">💧</div>
            Kelembapan DHT22
          </div>
        </div>
        <div class="value loading" id="kelembapan">
          <span>--</span>
          <span class="unit">%</span>
        </div>
        <span class="status" id="kelembabanStatus">Normal</span>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="icon light">💡</div>
            Sensor LDR
          </div>
        </div>
        <div class="value loading" id="cahaya">
          <span>--</span>
          <span class="unit">lux</span>
        </div>
        <span class="status" id="cahayaStatus">Normal</span>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="icon rain">🌧️</div>
            Sensor Hujan
          </div>
        </div>
        <div class="value loading" id="hujan">
          <span>--</span>
        </div>
        <span class="status" id="hujanStatus">Tidak Hujan</span>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="icon nfc">📡</div>
            NFC RC522
          </div>
        </div>
        <div class="value loading" id="nfc" style="font-size: 1.8em;">
          <span>Tap Kartu</span>
        </div>
        <span class="status" id="nfcStatus">Standby</span>
      </div>
    </div>
  </div>

  <script>
    // =================== KONFIGURASI API ===================
    const API_CONFIG = {
    iotServer: 'http://localhost/smarthome/index.php',

    bmkgAPI: 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=35.15.08.1006',

    location: {
      lat: -7.250445,
      lon: 112.768845,
      province: 'Jawa Timur',
      city: 'Surabaya'
    },

    endpoints: {
      sensorData: '/sensor/data',
      servoControl: '/servo/control',
      nfcData: '/nfc/data',
      deviceControl: '/device/control'
    },

    refreshInterval: 3000 // IoT update 3 detik
  };

    // =================== AI LOGIC ===================
    let aiData = {
      rainProbability: 0,
      temperatureTrend: 'stable',
      shouldCloseJemuran: false,
      lastAction: null
    };

    // Update waktu real-time
    function updateTime() {
      const now = new Date();
      const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      };
      document.getElementById('currentTime').textContent = now.toLocaleDateString('id-ID', options);
    }
    
    updateTime();
    setInterval(updateTime, 1000);

    // =================== BMKG DATA FETCHING ===================
    async function fetchBMKGData() {
      try {
        // Fetch data cuaca dari BMKG
        const response = await fetch(`${API_CONFIG.bmkgAPI}?adm4=${API_CONFIG.location.city}`);
        
        if (!response.ok) {
          throw new Error('Gagal mengambil data BMKG');
        }
        
        const data = await response.json();
        
        // Update tampilan data BMKG
        if (data && data.data && data.data[0]) {
          const weatherData = data.data[0].cuaca[0][0];
          
          document.getElementById('bmkgWeather').textContent = weatherData.weather_desc || '-';
          document.getElementById('bmkgTemp').textContent = weatherData.t || '-';
          document.getElementById('bmkgHumidity').textContent = weatherData.hu || '-';
          
          // Analisis kemungkinan hujan
          const weatherDesc = (weatherData.weather_desc || '').toLowerCase();
          if (weatherDesc.includes('hujan') || weatherDesc.includes('rain')) {
            document.getElementById('bmkgRain').textContent = 'Berpotensi Hujan';
            aiData.rainProbability = 80;
          } else if (weatherDesc.includes('berawan') || weatherDesc.includes('cloud')) {
            aiData.rainProbability = 50;
            document.getElementById('bmkgRain').textContent = 'Berawan';
          } else {
            aiData.rainProbability = 20;
            document.getElementById('bmkgRain').textContent = 'Cerah';
          }
        }
        
        return data;
      } catch (error) {
        console.error('Error fetching BMKG data:', error);
        document.getElementById('bmkgWeather').textContent = 'Error';
        return null;
      }
    }

    // =================== AI DECISION MAKING ===================
    async function runAIAnalysis(sensorData, bmkgData) {
      try {
        // Analisis data sensor
        const suhu = parseFloat(sensorData.suhu || 0);
        const kelembapan = parseFloat(sensorData.kelembapan || 0);
        const hujanDetected = sensorData.hujan === 1 || sensorData.hujan === true;
        
        // Logika AI untuk prediksi hujan
        let riskScore = 0;
        
        // 1. Jika sensor hujan sudah mendeteksi air
        if (hujanDetected) {
          riskScore += 50;
          document.getElementById('currentAnalysis').innerHTML = 
            '<strong style="color: #ff4757;">⚠️ HUJAN TERDETEKSI!</strong><br>Sensor mendeteksi air hujan.';
        }
        
        // 2. Analisis suhu (suhu turun tiba-tiba indikasi hujan)
        if (suhu < 26) {
          riskScore += 15;
        }
        
        // 3. Analisis kelembapan tinggi
        if (kelembapan > 80) {
          riskScore += 15;
        }
        
        // 4. Data BMKG
        riskScore += (aiData.rainProbability * 0.2);
        
        // Update prediksi cuaca
        if (riskScore > 60) {
          document.getElementById('weatherPrediction').innerHTML = 
            '<strong style="color: #ff4757;">Hujan Sangat Mungkin</strong><br>' +
            `Tingkat risiko: ${riskScore.toFixed(0)}%`;
        } else if (riskScore > 40) {
          document.getElementById('weatherPrediction').innerHTML = 
            '<strong style="color: #ffa502;">Berpotensi Hujan</strong><br>' +
            `Tingkat risiko: ${riskScore.toFixed(0)}%`;
        } else {
          document.getElementById('weatherPrediction').innerHTML = 
            '<strong style="color: #2ed573;">Cuaca Aman</strong><br>' +
            `Tingkat risiko: ${riskScore.toFixed(0)}%`;
        }
        
        // Rekomendasi sistem
        if (riskScore > 50) {
          document.getElementById('systemRecommendation').innerHTML = 
            '<strong style="color: #ff4757;">🚨 TUTUP JEMURAN SEKARANG!</strong><br>' +
            'Hujan akan segera turun.';
          aiData.shouldCloseJemuran = true;
        } else if (riskScore > 30) {
          document.getElementById('systemRecommendation').innerHTML = 
            '<strong style="color: #ffa502;">⚠️ Bersiap tutup jemuran</strong><br>' +
            'Pantau kondisi cuaca.';
        } else {
          document.getElementById('systemRecommendation').innerHTML = 
            '<strong style="color: #2ed573;">✅ Aman membuka jemuran</strong><br>' +
            'Cuaca cerah untuk menjemur.';
          aiData.shouldCloseJemuran = false;
        }
        
        // Aksi otomatis
        await executeAutoAction(riskScore, hujanDetected);
        
      } catch (error) {
        console.error('Error in AI analysis:', error);
      }
    }

    // =================== AUTO ACTION ===================
    async function executeAutoAction(riskScore, hujanDetected) {
      const jemuranMode = document.querySelector('#servoJemuranBadge').textContent;
      
      if (jemuranMode !== 'AUTO') {
        document.getElementById('autoAction').innerHTML = 
          '<strong>Mode Manual Aktif</strong><br>Otomasi dinonaktifkan.';
        return;
      }
      
      // Tutup jemuran jika risiko tinggi atau hujan terdeteksi
      if ((riskScore > 50 || hujanDetected) && aiData.lastAction !== 'close_jemuran') {
        document.getElementById('autoAction').innerHTML = 
          '<strong style="color: #ff4757;">🤖 MENUTUP JEMURAN...</strong><br>' +
          `Aksi diambil pada ${new Date().toLocaleTimeString('id-ID')}`;
        
        await controlServo('jemuran', 'tutup', true);
        aiData.lastAction = 'close_jemuran';
        
        document.getElementById('aiStatus').textContent = 
          '🚨 AI Action: Jemuran ditutup otomatis!';
      }
      // Buka jemuran jika aman
      else if (riskScore < 30 && !hujanDetected && aiData.lastAction !== 'open_jemuran') {
        document.getElementById('autoAction').innerHTML = 
          '<strong style="color: #2ed573;">🤖 MEMBUKA JEMURAN...</strong><br>' +
          `Cuaca aman. Aksi pada ${new Date().toLocaleTimeString('id-ID')}`;
        
        await controlServo('jemuran', 'buka', true);
        aiData.lastAction = 'open_jemuran';
        
        document.getElementById('aiStatus').textContent = 
          '✅ AI Action: Jemuran dibuka, cuaca aman';
      }
      else {
        document.getElementById('autoAction').innerHTML = 
          '<strong>Standby</strong><br>Memantau kondisi cuaca...';
        
        if (aiData.lastAction) {
          document.getElementById('aiStatus').textContent = 
            '🤖 AI System Active - Monitoring Weather Patterns';
        }
      }
    }

    // =================== SENSOR DATA UPDATE ===================
    async function updateSensorData() {
      try {
        const response = await fetch(`${API_CONFIG.iotServer}${API_CONFIG.endpoints.sensorData}`);
        
        if (!response.ok) {
          throw new Error('Gagal mengambil data sensor');
        }
        
        const data = await response.json();
        
        // Update Suhu DHT22
        if (data.suhu !== undefined) {
          const suhu = parseFloat(data.suhu).toFixed(1);
          document.getElementById('suhu').innerHTML = `<span>${suhu}</span><span class="unit">°C</span>`;
          document.getElementById('suhu').classList.remove('loading');
          
          const suhuStatus = document.getElementById('suhuStatus');
          if (suhu > 28) {
            suhuStatus.textContent = 'Panas';
            suhuStatus.className = 'status warning';
          } else if (suhu < 22) {
            suhuStatus.textContent = 'Dingin';
            suhuStatus.className = 'status';
          } else {
            suhuStatus.textContent = 'Normal';
            suhuStatus.className = 'status';
          }
        }

        // Update Kelembapan DHT22
        if (data.kelembapan !== undefined) {
          const kelembapan = parseInt(data.kelembapan);
          document.getElementById('kelembapan').innerHTML = `<span>${kelembapan}</span><span class="unit">%</span>`;
          document.getElementById('kelembapan').classList.remove('loading');
          
          const kelembabanStatus = document.getElementById('kelembabanStatus');
          if (kelembapan > 80) {
            kelembabanStatus.textContent = 'Sangat Lembab';
            kelembabanStatus.className = 'status warning';
          } else if (kelembapan > 70) {
            kelembabanStatus.textContent = 'Lembab';
            kelembabanStatus.className = 'status warning';
          } else {
            kelembabanStatus.textContent = 'Normal';
            kelembabanStatus.className = 'status';
          }
        }

        // Update Sensor LDR
        if (data.cahaya !== undefined) {
          const cahaya = parseInt(data.cahaya);
          document.getElementById('cahaya').innerHTML = `<span>${cahaya}</span><span class="unit">lux</span>`;
          document.getElementById('cahaya').classList.remove('loading');
          
          const cahayaStatus = document.getElementById('cahayaStatus');
          if (cahaya < 300) {
            cahayaStatus.textContent = 'Gelap';
            cahayaStatus.className = 'status warning';
          } else if (cahaya < 500) {
            cahayaStatus.textContent = 'Redup';
            cahayaStatus.className = 'status';
          } else {
            cahayaStatus.textContent = 'Terang';
            cahayaStatus.className = 'status';
          }
        }

        // Update Sensor Hujan
        if (data.hujan !== undefined) {
          const hujan = data.hujan === 1 || data.hujan === true;
          const hujanText = hujan ? 'Terdeteksi' : 'Tidak Hujan';
          document.getElementById('hujan').innerHTML = `<span style="font-size: 0.6em">${hujanText}</span>`;
          document.getElementById('hujan').classList.remove('loading');
          
          const hujanStatus = document.getElementById('hujanStatus');
          if (hujan) {
            hujanStatus.textContent = '🌧️ Hujan!';
            hujanStatus.className = 'status danger';
          } else {
            hujanStatus.textContent = 'Tidak Hujan';
            hujanStatus.className = 'status';
          }
        }

        // Update NFC RC522
        if (data.nfc !== undefined) {
          if (data.nfc.detected) {
            document.getElementById('nfc').innerHTML = `<span style="font-size: 0.7em">${data.nfc.uid || 'Kartu Terdeteksi'}</span>`;
            document.getElementById('nfc').classList.remove('loading');
            
            const nfcStatus = document.getElementById('nfcStatus');
            nfcStatus.textContent = data.nfc.name || 'Kartu Valid';
            nfcStatus.className = 'status';
            
            // Reset setelah 3 detik
            setTimeout(() => {
              document.getElementById('nfc').innerHTML = `<span>Tap Kartu</span>`;
              document.getElementById('nfcStatus').textContent = 'Standby';
            }, 3000);
          }
        }

        // Jalankan AI Analysis dengan data sensor terbaru
        const bmkgData = await fetchBMKGData();
        await runAIAnalysis(data, bmkgData);

      } catch (error) {
        console.error('Error mengambil data sensor:', error);
      }
    }

    // =================== SERVO CONTROL ===================
    async function controlServo(servoType, action, isAutomatic = false) {
      try {
        const response = await fetch(`${API_CONFIG.iotServer}${API_CONFIG.endpoints.servoControl}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            servo: servoType,
            action: action,
            automatic: isAutomatic
          })
        });

        if (!response.ok) {
          throw new Error('Gagal mengontrol servo');
        }

        const result = await response.json();
        
        if (result.success) {
          // Update UI berdasarkan tipe servo
          const badgeId = servoType === 'pintu' ? 'servoPintuBadge' : 'servoJemuranBadge';
          const statusId = servoType === 'pintu' ? 'servoPintuStatus' : 'servoJemuranStatus';
          const badge = document.getElementById(badgeId);
          const status = document.getElementById(statusId);
          
          // Update badge dan status
          if (action === 'auto') {
            badge.textContent = 'AUTO';
            badge.className = 'servo-status-badge auto';
            
            // Update active button
            const buttons = badge.closest('.servo-item').querySelectorAll('.servo-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            buttons[1].classList.add('active'); // Auto button
          } else if (action === 'buka') {
            if (!isAutomatic) {
              badge.textContent = 'MANUAL';
              badge.className = 'servo-status-badge open';
            }
            status.textContent = 'Terbuka';
            
            if (!isAutomatic) {
              const buttons = badge.closest('.servo-item').querySelectorAll('.servo-btn');
              buttons.forEach(btn => btn.classList.remove('active'));
              buttons[0].classList.add('active'); // Buka button
            }
          } else if (action === 'tutup') {
            if (!isAutomatic) {
              badge.textContent = 'MANUAL';
              badge.className = 'servo-status-badge closed';
            }
            status.textContent = 'Tertutup';
            
            if (!isAutomatic) {
              const buttons = badge.closest('.servo-item').querySelectorAll('.servo-btn');
              buttons.forEach(btn => btn.classList.remove('active'));
              buttons[2].classList.add('active'); // Tutup button
            }
          }
        }

      } catch (error) {
        console.error('Error mengontrol servo:', error);
        alert(`Gagal mengontrol servo ${servoType}. Periksa koneksi IoT Anda.`);
      }
    }

    // =================== INITIALIZATION ===================
    // Jalankan pertama kali
    updateSensorData();
    
    // Update data sensor secara berkala
    setInterval(updateSensorData, API_CONFIG.refreshInterval);
    
    // Update data BMKG setiap 10 menit (API BMKG tidak perlu terlalu sering)
    setInterval(fetchBMKGData, 600000);
  </script>
</body>
</html>