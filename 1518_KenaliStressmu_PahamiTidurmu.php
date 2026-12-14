<?php
$occupations = [
    'Student',
    'Software Engineer',
    'Doctor',
    'Nurse',
    'Teacher',
    'Accountant',
    'Engineer',
    'Lawyer',
    'Salesperson',
    'Sales Representative',
    'Scientist',
    'Manager',
];

$sleepDisorders = [
    [
        'value' => 'None',
        'shortName' => 'None (Tidak Ada)',
        'label' => '✓ None (Tidak Ada)',
        'description' => 'Tidak ada gangguan tidur spesifik yang dialami; pola tidur dievaluasi berdasarkan durasi, kualitas tidur, dan aktivitas harian.',
    ],
    [
        'value' => 'Insomnia',
        'shortName' => 'Insomnia',
        'label' => '🌙 Insomnia',
        'description' => 'Sulit memulai tidur, sering terbangun di malam hari, atau tidak bisa tidur kembali.',
    ],
    [
        'value' => 'Sleep Apnea',
        'shortName' => 'Sleep Apnea',
        'label' => '🫁 Sleep Apnea',
        'description' => 'Napas terhenti berulang kali saat tidur, sering disertai mendengkur keras.',
    ],
    [
        'value' => 'Restless Legs Syndrome (RLS)',
        'shortName' => 'Restless Legs Syndrome (RLS)',
        'label' => '🦵 Restless Legs Syndrome (RLS)',
        'description' => 'Rasa tidak nyaman atau kesemutan di kaki disertai dorongan kuat untuk menggerakkannya saat beristirahat.',
    ],
    [
        'value' => 'Narkolepsi & Hipersomnia',
        'shortName' => 'Narkolepsi & Hipersomnia',
        'label' => '😴 Narkolepsi & Hipersomnia',
        'description' => 'Kantuk berlebihan di siang hari atau serangan tidur mendadak.',
    ],
    [
        'value' => 'Parasomnia',
        'shortName' => 'Parasomnia',
        'label' => '🌌 Parasomnia',
        'description' => 'Perilaku tidak biasa saat tidur, seperti tidur berjalan (sleepwalking), sleep paralysis, mimpi buruk, atau sleep terror.',
    ],
    [
        'value' => 'Gangguan Ritme Sirkadian',
        'shortName' => 'Gangguan Ritme Sirkadian',
        'label' => '⏰ Gangguan Ritme Sirkadian',
        'description' => 'Jam biologis tubuh tidak selaras dengan waktu tidur-bangun, seperti jet lag atau gangguan akibat kerja shift.',
    ],
];

$sleepDisorderNotes = [
    [
        'name' => 'Insomnia',
        'description' => 'Sulit memulai tidur, sering terbangun di malam hari, atau tidak bisa tidur kembali.',
    ],
    [
        'name' => 'Sleep apnea',
        'description' => 'Napas terhenti berulang kali saat tidur, sering disertai mendengkur keras.',
    ],
    [
        'name' => 'Restless legs syndrome (RLS)',
        'description' => 'Rasa tidak nyaman atau kesemutan di kaki disertai dorongan kuat untuk menggerakkannya saat beristirahat.',
    ],
    [
        'name' => 'Narkolepsi & hipersomnia',
        'description' => 'Kantuk berlebihan di siang hari atau serangan tidur mendadak.',
    ],
    [
        'value' => null,
        'name' => 'Parasomnia',
        'description' => 'Perilaku tidak biasa saat tidur, seperti tidur berjalan (sleepwalking), sleep paralysis, mimpi buruk, atau sleep terror.',
    ],
    [
        'name' => 'Gangguan ritme sirkadian',
        'description' => 'Jam biologis tubuh tidak selaras dengan waktu tidur-bangun, seperti jet lag atau gangguan akibat kerja shift.',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kenali Stresmu, Pahami Tidurmu</title>
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Vue.js 3 CDN -->
  <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            skySoft: '#E0F2FE',
            skyMid: '#BAE6FD',
            blueMain: '#0284C7',
            blueDeep: '#1E3A8A',
            navyDark: '#0F172A',
            yellowSoft: '#FEF9C3',
            yellowWarm: '#FDE047',
          }
        }
      }
    }
  </script>
  <style>
    [v-cloak] { display: none; }
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(180deg, #E0F2FE 0%, #F8FAFC 45%, #FEF9C3 100%);
      min-height: 100vh;
    }
    .header-gradient {
      background: linear-gradient(135deg, #0284C7 0%, #1E3A8A 55%, #0F172A 100%);
    }
    .card-shadow {
      box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.07), 0 4px 12px -4px rgba(2, 132, 199, 0.08);
    }
    /* Custom Range Slider Styling */
    input[type="range"] {
      -webkit-appearance: none;
      appearance: none;
      width: 100%;
      background: transparent;
      cursor: pointer;
    }
    input[type="range"]::-webkit-slider-runnable-track {
      height: 8px;
      border-radius: 9999px;
      background: #BAE6FD;
    }
    input[type="range"]::-moz-range-track {
      height: 8px;
      border-radius: 9999px;
      background: #BAE6FD;
    }
    input[type="range"]::-webkit-slider-thumb {
      -webkit-appearance: none;
      appearance: none;
      width: 20px;
      height: 20px;
      border-radius: 9999px;
      background: #0284C7;
      border: 3px solid #FEF9C3;
      margin-top: -6px;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.25);
      transition: transform 0.15s ease, background-color 0.15s ease;
    }
    input[type="range"]::-moz-range-thumb {
      width: 20px;
      height: 20px;
      border-radius: 9999px;
      background: #0284C7;
      border: 3px solid #FEF9C3;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.25);
      transition: transform 0.15s ease, background-color 0.15s ease;
    }
    input[type="range"]::-webkit-slider-thumb:hover {
      transform: scale(1.1);
      background: #1E3A8A;
    }
  </style>
</head>
<body class="text-navyDark antialiased selection:bg-yellowWarm selection:text-navyDark">
  <div id="app" v-cloak class="min-h-screen flex flex-col">

    <!-- HEADER GRADASI BIRU MUDA KE BIRU GELAP -->
    <header class="header-gradient text-white relative overflow-hidden">
      <div class="absolute -top-24 -right-16 w-72 h-72 rounded-full bg-skyMid/15 blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-yellowSoft/15 blur-3xl pointer-events-none"></div>

      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 relative z-10">
        <div class="max-w-3xl">
          <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight">
            Kenali Stresmu, Pahami Tidurmu
          </h1>
          <p class="text-skySoft text-xs sm:text-sm mt-2.5 leading-relaxed">
            Skrining awal untuk mengetahui tingkat stresmu (<span class="text-yellowWarm font-semibold">Rendah / Sedang / Tinggi</span>) melalui analisis pola tidur, detak jantung, dan gaya hidup harian.
          </p>
        </div>
      </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- KOLOM KIRI (7 KOLOM): FORM INPUT PENGGUNA -->
        <section class="lg:col-span-7 bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 card-shadow space-y-6">
          <!-- Header Kartu Form + Tombol Reset Form -->
          <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
              <h2 class="text-lg sm:text-xl font-extrabold text-navyDark">Form Skrining Tidur &amp; Gaya Hidup</h2>
              <p class="text-xs text-slate-500 mt-0.5">Pilih kondisi dan geser slider sesuai keadaanmu saat ini.</p>
            </div>
            <button
              type="button"
              @click="resetForm"
              class="px-4 py-2.5 rounded-xl bg-yellowSoft hover:bg-yellowWarm/80 text-navyDark border border-yellowWarm text-xs font-extrabold transition cursor-pointer inline-flex items-center gap-1.5 shadow-xs"
            >
              <span>↺</span>
              <span>Reset Form</span>
            </button>
          </div>

          <!-- BAGIAN 1: PROFIL & KATEGORI -->
          <div class="space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-blueMain">1. Profil &amp; Kategori</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

              <!-- Gender -->
              <div class="bg-slate-50/80 rounded-2xl p-3.5 border border-slate-200/70">
                <label class="block text-xs font-bold text-navyDark mb-2">Jenis Kelamin (Gender)</label>
                <div class="grid grid-cols-2 gap-2">
                  <button
                    type="button"
                    v-for="g in ['Laki-laki', 'Perempuan']"
                    :key="g"
                    @click="selectOption('gender', g)"
                    :class="form.gender === g
                      ? 'bg-blueDeep text-white border-blueDeep shadow-sm'
                      : 'bg-white text-slate-700 border-slate-200 hover:border-blueMain hover:bg-skySoft/40'"
                    class="py-2.5 px-3 rounded-xl text-xs font-bold border transition cursor-pointer"
                  >
                    {{ g === 'Laki-laki' ? '👨 Laki-laki' : '👩 Perempuan' }}
                  </button>
                </div>
              </div>

              <!-- Age -->
              <div class="bg-slate-50/80 rounded-2xl p-3.5 border border-slate-200/70 flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Usia (Age)</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-skySoft text-blueDeep font-extrabold">{{ form.age }} Tahun</span>
                </div>
                <input
                  type="range"
                  min="17"
                  max="70"
                  step="1"
                  v-model.number="form.age"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-400 mt-1.5">
                  <span>17 th</span>
                  <span>43 th</span>
                  <span>70 th</span>
                </div>
              </div>

              <!-- Occupation -->
              <div class="bg-slate-50/80 rounded-2xl p-3.5 border border-slate-200/70">
                <label class="block text-xs font-bold text-navyDark mb-2">Pekerjaan (Occupation)</label>
                <select
                  v-model="form.occupation"
                  @change="markInteracted"
                  :class="form.occupation === '' ? 'text-slate-400' : 'text-navyDark font-semibold'"
                  class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blueMain focus:border-blueMain transition"
                >
                  <option value="">-- Pilih Pekerjaan --</option>
                  <option v-for="occ in occupations" :key="occ" :value="occ" class="text-navyDark">{{ occ }}</option>
                </select>
              </div>

              <!-- BMI Category -->
              <div class="bg-slate-50/80 rounded-2xl p-3.5 border border-slate-200/70">
                <label class="block text-xs font-bold text-navyDark mb-2">Kategori BMI</label>
                <div class="grid grid-cols-3 gap-1.5">
                  <button
                    type="button"
                    v-for="bmi in ['Normal', 'Overweight', 'Obese']"
                    :key="bmi"
                    @click="selectOption('bmiCategory', bmi)"
                    :class="form.bmiCategory === bmi
                      ? 'bg-blueMain text-white border-blueMain shadow-sm'
                      : 'bg-white text-slate-700 border-slate-200 hover:border-blueMain hover:bg-skySoft/40'"
                    class="py-2.5 px-2 rounded-xl text-xs font-bold border transition cursor-pointer"
                  >
                    {{ bmi }}
                  </button>
                </div>
              </div>

            </div>
          </div>

          <!-- BAGIAN 2: POLA & KUALITAS TIDUR -->
          <div class="pt-2 border-t border-slate-100 space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-blueMain">2. Pola &amp; Kualitas Tidur</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

              <!-- Sleep Duration -->
              <div class="bg-skySoft/45 rounded-2xl p-4 border border-skyMid/80">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Durasi Tidur</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-white text-blueDeep font-extrabold shadow-2xs">{{ form.sleepDuration.toFixed(1) }} jam/hari</span>
                </div>
                <input
                  type="range"
                  min="4.0"
                  max="10.0"
                  step="0.1"
                  v-model.number="form.sleepDuration"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-500 mt-1.5">
                  <span>4.0 jam</span>
                  <span>7.0 jam</span>
                  <span>10.0 jam</span>
                </div>
              </div>

              <!-- Quality of Sleep -->
              <div class="bg-yellowSoft/65 rounded-2xl p-4 border border-yellowWarm/80">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Kualitas Tidur (1–10)</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-white text-navyDark font-extrabold shadow-2xs">{{ form.qualityOfSleep }} / 10</span>
                </div>
                <input
                  type="range"
                  min="1"
                  max="10"
                  step="1"
                  v-model.number="form.qualityOfSleep"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-600 mt-1.5">
                  <span>1 (Buruk)</span>
                  <span>5 (Cukup)</span>
                  <span>10 (Sangat Baik)</span>
                </div>
              </div>

              <!-- Sleep Disorder -->
              <div class="sm:col-span-2 space-y-3">
                <div class="flex items-center justify-between">
                  <label class="block text-xs font-bold text-navyDark">Gangguan Tidur (Sleep Disorder)</label>
                  <span v-if="form.sleepDisorder" class="text-[11px] font-bold text-blueMain">
                    Terpilih: {{ activeDisorderObj.shortName }}
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                  <button
                    type="button"
                    v-for="sd in sleepDisorders"
                    :key="sd.value"
                    @click="selectOption('sleepDisorder', sd.value)"
                    :class="form.sleepDisorder === sd.value
                      ? 'bg-blueDeep text-yellowSoft border-blueDeep shadow-sm'
                      : 'bg-white text-slate-700 border-slate-200 hover:border-blueMain hover:bg-skySoft/35'"
                    class="py-2.5 px-3 rounded-xl text-xs font-bold border transition cursor-pointer text-left leading-snug"
                  >
                    {{ sd.label }}
                  </button>
                </div>

                <!-- Catatan Jenis Gangguan Tidur -->
                <div class="rounded-2xl bg-skySoft/35 border border-skyMid/90 p-3.5">
                  <button
                    type="button"
                    @click="showDisorderNotes = !showDisorderNotes"
                    class="w-full flex items-center justify-between text-left cursor-pointer"
                  >
                    <span class="text-xs font-extrabold text-blueDeep flex items-center gap-1.5">
                      <span>ℹ️</span>
                      <span>Catatan Jenis Gangguan Tidur (Penjelasan Istilah)</span>
                    </span>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white text-blueMain border border-skyMid">
                      {{ showDisorderNotes ? 'Sembunyikan ▲' : 'Lihat Detail ▼' }}
                    </span>
                  </button>

                  <div v-if="showDisorderNotes" class="mt-3 pt-3 border-t border-skyMid/70">
                    <ul class="text-xs text-slate-700 space-y-2 list-disc pl-4 leading-relaxed">
                      <li v-for="note in sleepDisorderNotes" :key="note.name">
                        <strong class="text-navyDark">{{ note.name }}:</strong> {{ note.description }}
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- BAGIAN 3: AKTIVITAS & INDIKATOR VITAL -->
          <div class="pt-2 border-t border-slate-100 space-y-4">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-blueMain">3. Aktivitas Fisik &amp; Detak Jantung</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

              <!-- Physical Activity Level -->
              <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/70">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Aktivitas Fisik</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-skySoft text-blueDeep font-extrabold">{{ form.physicalActivity }} menit/hari</span>
                </div>
                <input
                  type="range"
                  min="15"
                  max="90"
                  step="5"
                  v-model.number="form.physicalActivity"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-400 mt-1.5">
                  <span>15 mnt</span>
                  <span>50 mnt</span>
                  <span>90 mnt</span>
                </div>
              </div>

              <!-- Heart Rate -->
              <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/70">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Detak Jantung Istirahat</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-skySoft text-blueDeep font-extrabold">{{ form.heartRate }} bpm</span>
                </div>
                <input
                  type="range"
                  min="55"
                  max="110"
                  step="1"
                  v-model.number="form.heartRate"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-400 mt-1.5">
                  <span>55 bpm</span>
                  <span>80 bpm</span>
                  <span>110 bpm</span>
                </div>
              </div>

              <!-- Daily Steps -->
              <div class="sm:col-span-2 bg-slate-50/80 rounded-2xl p-4 border border-slate-200/70">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                  <span class="text-navyDark">Langkah Harian (Daily Steps)</span>
                  <span class="px-2.5 py-0.5 rounded-lg bg-blueDeep text-yellowSoft font-extrabold">{{ form.dailySteps.toLocaleString('id-ID') }} langkah</span>
                </div>
                <input
                  type="range"
                  min="1500"
                  max="15000"
                  step="500"
                  v-model.number="form.dailySteps"
                  @input="markInteracted"
                />
                <div class="flex justify-between text-[11px] text-slate-400 mt-1.5">
                  <span>1.500 langkah</span>
                  <span>8.000 langkah</span>
                  <span>15.000 langkah</span>
                </div>
              </div>

            </div>
          </div>
        </section>

        <!-- KOLOM KANAN (5 KOLOM): PANEL HASIL SKRINING (STICKY) -->
        <aside class="lg:col-span-5 lg:sticky lg:top-6 space-y-5">

          <!-- STATE A: FORM BELUM DIISI / BARU SAJA DIRESET -->
          <div
            v-if="!hasInteracted"
            class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-dashed border-skyMid card-shadow text-center space-y-4"
          >
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-skySoft to-yellowSoft border border-skyMid flex items-center justify-center text-3xl shadow-xs">
              🧭
            </div>
            <div class="inline-block px-3 py-1 rounded-full bg-yellowSoft text-navyDark text-[11px] font-extrabold tracking-wide">
              Menunggu Input Pengguna
            </div>
            <h3 class="text-lg sm:text-xl font-extrabold text-navyDark leading-snug">
              Form Telah Direset
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
              Silakan pilih opsi dan geser slider sesuai kondisimu untuk melihat hasil skrining tingkat stres.
            </p>
            <div class="pt-2">
              <div class="rounded-2xl bg-skySoft/45 border border-skyMid/70 p-3.5 text-left text-xs text-blueDeep space-y-1.5">
                <p class="font-bold">💡 Panduan Singkat:</p>
                <p class="text-slate-600 leading-relaxed">
                  Seluruh pilihan tombol saat ini kosong dan slider berada di posisi minimum. Mulai pilih salah satu opsi atau geser slider di sebelah kiri untuk menampilkan hasil analisis otomatis.
                </p>
              </div>
            </div>
          </div>

          <!-- STATE B: HASIL SKRINING AKTIF -->
          <template v-else>
            <!-- Kartu Utama Hasil Prediksi -->
            <div class="bg-navyDark text-white rounded-3xl p-6 card-shadow border border-blueDeep relative overflow-hidden">
              <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-blueMain/25 blur-2xl pointer-events-none"></div>

              <div class="flex items-center justify-between gap-2 relative z-10">
                <span class="text-xs font-bold uppercase tracking-wider text-skyMid">
                  Hasil Skrining Tingkat Stres
                </span>
                <span class="px-3 py-1 rounded-full bg-yellowSoft text-navyDark text-xs font-extrabold">
                  Indeks: {{ screeningResult.stressIndex.toFixed(1) }} / 8.0
                </span>
              </div>

              <div class="mt-4 relative z-10">
                <p class="text-xs text-skySoft/80">Kategori Terprediksi:</p>
                <div class="mt-1 flex flex-wrap items-center gap-2.5">
                  <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight" :class="screeningResult.titleColor">
                    Stres {{ screeningResult.category }}
                  </h2>
                  <span class="px-3 py-1 rounded-xl bg-white/15 text-xs font-bold text-white">
                    Confidence {{ screeningResult.confidence }}%
                  </span>
                </div>
                <p class="text-xs text-slate-300 mt-2.5 leading-relaxed">
                  {{ screeningResult.summary }}
                </p>
              </div>

              <!-- Bar Probabilitas -->
              <div class="mt-6 space-y-3 relative z-10">
                <div class="flex justify-between text-[11px] font-semibold text-skyMid">
                  <span>Distribusi Probabilitas</span>
                  <span>Skor</span>
                </div>
                <div v-for="item in screeningResult.probabilities" :key="item.label">
                  <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-white">
                      {{ item.label }}
                      <span class="text-[11px] font-normal text-slate-300">({{ item.range }})</span>
                    </span>
                    <span class="text-yellowWarm">{{ item.prob }}%</span>
                  </div>
                  <div class="w-full h-2.5 bg-white/10 rounded-full overflow-hidden">
                    <div
                      class="h-full rounded-full transition-all duration-300"
                      :class="item.barColor"
                      :style="{ width: item.prob + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Faktor Gaya Hidup yang Berkontribusi -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 card-shadow">
              <h3 class="text-sm sm:text-base font-extrabold text-navyDark flex items-center gap-2">
                <span>📌</span> Faktor Utama yang Memengaruhi
              </h3>
              <p class="text-xs text-slate-500 mt-0.5 mb-3.5">
                Ringkasan indikator gaya hidup berdasarkan data yang kamu masukkan:
              </p>
              <div class="space-y-2.5">
                <div
                  v-for="factor in screeningResult.topFactors"
                  :key="factor.feature"
                  class="flex items-start justify-between gap-3 p-3 rounded-2xl bg-skySoft/35 border border-skyMid/70"
                >
                  <div>
                    <p class="text-xs font-bold text-blueDeep">{{ factor.feature }}</p>
                    <p class="text-xs text-slate-700 mt-0.5 leading-relaxed">{{ factor.detail }}</p>
                  </div>
                  <span
                    :class="factor.badgeClass"
                    class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold shrink-0"
                  >
                    {{ factor.badge }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Catatan Gangguan Tidur Terpilih (jika ada) -->
            <div
              v-if="activeDisorderObj"
              class="bg-skySoft/50 rounded-3xl p-5 border border-skyMid card-shadow"
            >
              <h3 class="text-xs sm:text-sm font-extrabold text-blueDeep flex items-center gap-2 mb-1.5">
                <span>🩺</span> Info Gangguan Tidur: {{ activeDisorderObj.shortName }}
              </h3>
              <p class="text-xs text-navyDark leading-relaxed">
                {{ activeDisorderObj.description }}
              </p>
            </div>

            <!-- Rekomendasi Praktis -->
            <div class="bg-yellowSoft/80 rounded-3xl p-5 sm:p-6 border border-yellowWarm card-shadow">
              <h3 class="text-sm sm:text-base font-extrabold text-navyDark flex items-center gap-2 mb-2">
                <span>💡</span> Rekomendasi Tidur &amp; Gaya Hidup
              </h3>
              <p class="text-xs sm:text-sm text-navyDark leading-relaxed font-medium">
                {{ screeningResult.recommendation }}
              </p>
            </div>
          </template>

        </aside>

      </div>
    </main>

  </div>

  <script>
    const { createApp, ref, reactive, computed } = Vue;

    // Data disuntikkan langsung dari array PHP
    const OCCUPATIONS = <?= json_encode($occupations, JSON_UNESCAPED_UNICODE) ?>;
    const SLEEP_DISORDERS = <?= json_encode($sleepDisorders, JSON_UNESCAPED_UNICODE) ?>;
    const SLEEP_DISORDER_NOTES = <?= json_encode($sleepDisorderNotes, JSON_UNESCAPED_UNICODE) ?>;

    createApp({
      setup() {
        const hasInteracted = ref(false);
        const showDisorderNotes = ref(true);

        const occupations = ref(OCCUPATIONS);
        const sleepDisorders = ref(SLEEP_DISORDERS);
        const sleepDisorderNotes = ref(SLEEP_DISORDER_NOTES);

        const createEmptyForm = () => ({
          gender: null,
          age: 17,
          occupation: '',
          bmiCategory: null,
          sleepDuration: 4.0,
          qualityOfSleep: 1,
          physicalActivity: 15,
          heartRate: 55,
          dailySteps: 1500,
          sleepDisorder: null
        });

        const form = reactive(createEmptyForm());

        const markInteracted = () => {
          hasInteracted.value = true;
        };

        const selectOption = (field, value) => {
          form[field] = form[field] === value ? null : value;
          hasInteracted.value = true;
        };

        const resetForm = () => {
          Object.assign(form, createEmptyForm());
          hasInteracted.value = false;
        };

        const activeDisorderObj = computed(() => {
          if (!form.sleepDisorder) return null;
          return sleepDisorders.value.find((d) => d.value === form.sleepDisorder) || null;
        });

        const screeningResult = computed(() => {
          let stressLoad = 0.0;
          const factors = [];

          // 1. Quality of Sleep (1 - 10)
          if (form.qualityOfSleep >= 8) {
            stressLoad -= 1.35;
            factors.push({
              feature: 'Kualitas Tidur',
              detail: `Skor kualitas tidur baik (${form.qualityOfSleep}/10) membantu menjaga kestabilan mental.`,
              badge: 'Menurunkan Stres',
              badgeClass: 'bg-skySoft text-blueDeep'
            });
          } else if (form.qualityOfSleep >= 5) {
            stressLoad += 0.25;
            factors.push({
              feature: 'Kualitas Tidur',
              detail: `Kualitas tidur berada di level menengah (${form.qualityOfSleep}/10).`,
              badge: 'Stres Sedang',
              badgeClass: 'bg-yellowSoft text-navyDark'
            });
          } else {
            stressLoad += 1.45;
            factors.push({
              feature: 'Kualitas Tidur',
              detail: `Kualitas tidur rendah (${form.qualityOfSleep}/10) meningkatkan kerentanan terhadap stres.`,
              badge: 'Menaikkan Stres',
              badgeClass: 'bg-navyDark text-yellowWarm'
            });
          }

          // 2. Sleep Duration (4.0 - 10.0 jam)
          if (form.sleepDuration >= 7.0 && form.sleepDuration <= 8.5) {
            stressLoad -= 1.05;
            factors.push({
              feature: 'Durasi Tidur',
              detail: `Durasi tidur ${form.sleepDuration.toFixed(1)} jam/hari mendukung pemulihan tubuh secara optimal.`,
              badge: 'Menurunkan Stres',
              badgeClass: 'bg-skySoft text-blueDeep'
            });
          } else if (form.sleepDuration >= 6.0) {
            stressLoad += 0.35;
            factors.push({
              feature: 'Durasi Tidur',
              detail: `Durasi tidur ${form.sleepDuration.toFixed(1)} jam/hari sedikit di bawah durasi ideal.`,
              badge: 'Stres Sedang',
              badgeClass: 'bg-yellowSoft text-navyDark'
            });
          } else {
            stressLoad += 1.35;
            factors.push({
              feature: 'Durasi Tidur',
              detail: `Durasi tidur singkat (${form.sleepDuration.toFixed(1)} jam/hari) memicu kelelahan fisik dan stres.`,
              badge: 'Menaikkan Stres',
              badgeClass: 'bg-navyDark text-yellowWarm'
            });
          }

          // 3. Heart Rate (55 - 110 bpm)
          if (form.heartRate >= 85) {
            stressLoad += 0.9;
            factors.push({
              feature: 'Detak Jantung Istirahat',
              detail: `Detak jantung ${form.heartRate} bpm cenderung tinggi dan sering berkorelasi dengan beban stres.`,
              badge: 'Menaikkan Stres',
              badgeClass: 'bg-navyDark text-yellowWarm'
            });
          } else if (form.heartRate >= 75) {
            stressLoad += 0.25;
            factors.push({
              feature: 'Detak Jantung Istirahat',
              detail: `Detak jantung ${form.heartRate} bpm berada pada kategori menengah.`,
              badge: 'Stres Sedang',
              badgeClass: 'bg-yellowSoft text-navyDark'
            });
          } else {
            stressLoad -= 0.45;
            factors.push({
              feature: 'Detak Jantung Istirahat',
              detail: `Detak jantung ${form.heartRate} bpm tergolong tenang dan stabil.`,
              badge: 'Menurunkan Stres',
              badgeClass: 'bg-skySoft text-blueDeep'
            });
          }

          // 4. Physical Activity & Daily Steps
          if (form.physicalActivity >= 55 && form.dailySteps >= 7000) {
            stressLoad -= 0.55;
          } else if (form.physicalActivity <= 30 && form.dailySteps <= 4000) {
            stressLoad += 0.45;
          }

          // 5. BMI Category
          if (form.bmiCategory === 'Obese') {
            stressLoad += 0.45;
          } else if (form.bmiCategory === 'Overweight') {
            stressLoad += 0.25;
          } else if (form.bmiCategory === 'Normal') {
            stressLoad -= 0.15;
          }

          // 6. Sleep Disorder
          if (form.sleepDisorder && form.sleepDisorder !== 'None') {
            stressLoad += 0.7;
          } else if (form.sleepDisorder === 'None') {
            stressLoad -= 0.2;
          }

          // 7. Occupation & Age
          if (form.occupation === 'Student' || ['Doctor', 'Nurse', 'Salesperson', 'Sales Representative'].includes(form.occupation)) {
            stressLoad += 0.2;
          }
          if (form.age >= 50) {
            stressLoad += 0.2;
          }

          // Konversi ke skala 3.0 - 8.0
          const rawScore = 5.1 + stressLoad * 0.85;
          const stressIndex = Math.min(8.0, Math.max(3.0, Number(rawScore.toFixed(1))));

          // Probabilitas Softmax untuk 3 kelas
          const logitRendah = 1.4 - stressLoad * 1.15;
          const logitSedang = 1.15 - Math.abs(stressLoad - 0.15) * 1.1;
          const logitTinggi = -1.25 + stressLoad * 1.25;

          const eR = Math.exp(logitRendah);
          const eS = Math.exp(logitSedang);
          const eT = Math.exp(logitTinggi);
          const sumE = eR + eS + eT;

          const pRendah = Math.round((eR / sumE) * 100);
          const pSedang = Math.round((eS / sumE) * 100);
          const pTinggi = Math.max(0, 100 - pRendah - pSedang);

          const probabilities = [
            { label: 'Rendah', range: 'Skala 3.0–4.9', prob: pRendah, barColor: 'bg-skyMid' },
            { label: 'Sedang', range: 'Skala 5.0–6.4', prob: pSedang, barColor: 'bg-yellowWarm' },
            { label: 'Tinggi', range: 'Skala 6.5–8.0', prob: pTinggi, barColor: 'bg-blueMain' }
          ];

          let category = 'Sedang';
          let confidence = pSedang;
          let titleColor = 'text-yellowWarm';
          let summary = 'Pola tidur dan aktivitas harianmu menunjukkan tingkat stres menengah; menjaga konsistensi jam istirahat akan membantu menurunkan beban stres.';
          let recommendation = 'Usahakan tidur 7–8 jam setiap malam di jam yang konsisten, kurangi paparan layar gawai sebelum tidur, dan lakukan aktivitas fisik ringan minimal 30 menit per hari.';

          if (stressIndex < 5.0) {
            category = 'Rendah';
            confidence = pRendah;
            titleColor = 'text-skyMid';
            summary = 'Durasi dan kualitas tidur serta indikator harianmu berada dalam kondisi seimbang sehingga tingkat stres tergolong rendah.';
            recommendation = 'Pertahankan pola tidur teratur, hidrasi yang cukup, serta rutinitas olahraga harian agar kesehatan fisik dan mental tetap optimal.';
          } else if (stressIndex >= 6.5) {
            category = 'Tinggi';
            confidence = pTinggi;
            titleColor = 'text-yellowSoft';
            summary = 'Kombinasi kualitas atau durasi tidur yang kurang optimal, detak jantung, atau gangguan tidur mengindikasikan tingkat stres tinggi.';
            recommendation = 'Prioritaskan waktu istirahat malam, terapkan teknik relaksasi pernapasan sebelum tidur, batasi konsumsi kafein sore hari, dan pertimbangkan konsultasi ke tenaga profesional bila keluhan berlanjut.';
          }

          return {
            stressIndex,
            category,
            confidence,
            titleColor,
            summary,
            recommendation,
            probabilities,
            topFactors: factors.slice(0, 3)
          };
        });

        return {
          hasInteracted,
          showDisorderNotes,
          occupations,
          sleepDisorders,
          sleepDisorderNotes,
          form,
          markInteracted,
          selectOption,
          resetForm,
          activeDisorderObj,
          screeningResult
        };
      }
    }).mount('#app');
  </script>
</body>
</html>