<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Conversor de Medidas</title>
  <link rel="stylesheet" href="style/conversor.css">
</head>
<body>
  <div class="container">
    <div class="card">
      <h1>Conversor de Medidas</h1>
      <p class="lead">Converta entre unidades de comprimento, massa, volume e temperatura. Selecione a categoria, escolha unidades e veja o resultado instantaneamente.</p>

      <div class="row">
        <div class="col">
          <label for="category">Categoria</label>
          <select id="category">
            <option value="length">Comprimento</option>
            <option value="mass">Massa</option>
            <option value="volume">Volume</option>
            <option value="temperature">Temperatura</option>
          </select>
        </div>
        <div class="col">
          <label for="value">Valor</label>
          <input id="value" type="number" step="any" value="1" />
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label for="from">De</label>
          <select id="from"></select>
        </div>
        <div class="col">
          <label for="to">Para</label>
          <select id="to"></select>
        </div>
        <div style="align-self:end">
          <button id="swap">Trocar ↔</button>
        </div>
      </div>

      <div class="result" id="result">Resultado: <strong id="resValue">—</strong></div>

      <div style="margin-top:12px" class="small">Observação: temperatura utiliza fórmulas específicas (C ↔ F ↔ K). Outros grupos usam fatores de conversão via unidade base.</div>

      <footer>Feito para estudo — Editorável.</footer>
    </div>
  </div>

  <script>
    // Definição de unidades por categoria e fatores para converter para uma unidade base
    const UNITS = {
      length: {
        base: 'm',
        units: {
          m: {name: 'Metro (m)', factor: 1},
          cm: {name: 'Centímetro (cm)', factor: 0.01},
          mm: {name: 'Milímetro (mm)', factor: 0.001},
          km: {name: 'Quilômetro (km)', factor: 1000},
          in: {name: 'Polegada (in)', factor: 0.0254},
          ft: {name: 'Pé (ft)', factor: 0.3048},
          yd: {name: 'Jarda (yd)', factor: 0.9144},
          mi: {name: 'Milha (mi)', factor: 1609.344}
        }
      },
      mass: {
        base: 'kg',
        units: {
          kg: {name: 'Quilograma (kg)', factor: 1},
          g:  {name: 'Grama (g)', factor: 0.001},
          mg: {name: 'Miligrama (mg)', factor: 0.000001},
          lb: {name: 'Libra (lb)', factor: 0.45359237},
          oz: {name: 'Onça (oz)', factor: 0.028349523125}
        }
      },
      volume: {
        base: 'L',
        units: {
          L: {name: 'Litro (L)', factor: 1},
          mL:{name: 'Mililitro (mL)', factor: 0.001},
          cup:{name: 'Xícara (cup)', factor: 0.24},
          tbsp:{name: 'Colher de sopa (tbsp)', factor: 0.015},
          tsp:{name: 'Colher de chá (tsp)', factor: 0.005},
          m3:{name: 'Metro cúbico (m³)', factor: 1000}
        }
      },
      temperature: {
        units: {
          C: {name: 'Celsius (°C)'},
          F: {name: 'Fahrenheit (°F)'},
          K: {name: 'Kelvin (K)'}
        }
      }
    };

    // Elementos
    const categoryEl = document.getElementById('category');
    const fromEl = document.getElementById('from');
    const toEl = document.getElementById('to');
    const valueEl = document.getElementById('value');
    const resValueEl = document.getElementById('resValue');
    const swapBtn = document.getElementById('swap');

    function populateUnits() {
      const cat = categoryEl.value;
      fromEl.innerHTML = '';
      toEl.innerHTML = '';

      if (cat === 'temperature') {
        for (const key of Object.keys(UNITS.temperature.units)){
          const opt1 = document.createElement('option'); opt1.value = key; opt1.textContent = UNITS.temperature.units[key].name; fromEl.appendChild(opt1);
          const opt2 = document.createElement('option'); opt2.value = key; opt2.textContent = UNITS.temperature.units[key].name; toEl.appendChild(opt2);
        }
      } else {
        const units = UNITS[cat].units;
        for (const key of Object.keys(units)){
          const opt1 = document.createElement('option'); opt1.value = key; opt1.textContent = units[key].name; fromEl.appendChild(opt1);
          const opt2 = document.createElement('option'); opt2.value = key; opt2.textContent = units[key].name; toEl.appendChild(opt2);
        }
      }
      fromEl.selectedIndex = 0;
      toEl.selectedIndex = 1 < toEl.options.length ? 1 : 0;
      compute();
    }

    function compute(){
      const cat = categoryEl.value;
      const from = fromEl.value;
      const to = toEl.value;
      let val = parseFloat(valueEl.value);
      if (Number.isNaN(val)) { resValueEl.textContent = 'Valor inválido'; return }

      let result;
      if (cat === 'temperature') {
        result = convertTemperature(val, from, to);
      } else {
        // converte de -> base -> to
        const units = UNITS[cat].units;
        const toBase = val * units[from].factor; // valor em unidade base
        result = toBase / units[to].factor;
      }

      // formata com casas decimais adaptativas
      resValueEl.textContent = formatNumber(result) + ' ' + (cat === 'temperature' ? UNITS.temperature.units[to].name : UNITS[cat].units[to].name);
    }

    function convertTemperature(value, from, to){
      // primeiro converte tudo para Celsius
      let c;
      if (from === 'C') c = value;
      else if (from === 'F') c = (value - 32) * 5/9;
      else if (from === 'K') c = value - 273.15;

      // converte de Celsius para destino
      if (to === 'C') return c;
      if (to === 'F') return (c * 9/5) + 32;
      if (to === 'K') return c + 273.15;
      return NaN;
    }

    function formatNumber(n) {
      if (!isFinite(n)) return '—';
      // número inteiro?
      if (Math.abs(n - Math.round(n)) < 1e-9) return Math.round(n).toString();
      // caso contrário, limitar casas
      return Number(n.toFixed(6)).toString();
    }

    // eventos
    categoryEl.addEventListener('change', populateUnits);
    fromEl.addEventListener('change', compute);
    toEl.addEventListener('change', compute);
    valueEl.addEventListener('input', compute);
    swapBtn.addEventListener('click', () =>{
      const a = fromEl.selectedIndex;
      const b = toEl.selectedIndex;
      fromEl.selectedIndex = b;
      toEl.selectedIndex = a;
      compute();
    });
    
    populateUnits();
  </script>
</body>
</html>
