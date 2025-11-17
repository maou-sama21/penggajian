@vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>[x-cloak] { display: none !important; }</style>
<div class="max-w-xl mx-auto bg-white shadow-xl rounded-xl p-6 mt-6 border border-gray-200">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Presensi Lokasi + Foto</h2>
    <p class="text-sm text-gray-500 mb-6">Silakan ambil foto sebagai bukti presensi. Sistem akan otomatis menyimpan lokasi dan waktu Anda.</p>

    <form method="POST" onsubmit="return validateForm()" action="{{ route('presensi.store.sales') }}">
        @csrf

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="hidden" name="waktu_presensi" id="waktu_presensi">
        <input type="hidden" name="photo_data" id="photo_data">

        <div class="relative rounded-md overflow-hidden border border-gray-300 mb-4">
            <video id="video" autoplay class="w-full object-cover h-64 bg-black rounded-md"></video>
        </div>

        <div id="preview" class="hidden mb-6">
            <label class="text-sm text-gray-600 block mb-2">Preview Foto:</label>
            <img id="previewImage" class="w-full rounded-md border shadow-sm" />
        </div>

        <div class="mb-6 text-sm text-gray-600 space-y-1">
            <div><strong>Latitude:</strong> <span id="lat_info">-</span></div>
            <div><strong>Longitude:</strong> <span id="long_info">-</span></div>
            <div><strong>Waktu:</strong> <span id="waktu_info">-</span></div>
        </div>

        <div class="flex justify-between items-center gap-4">
            <button type="button" onclick="takePicture()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-medium shadow">
                📸 Ambil Foto
            </button>
            <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg font-medium shadow">
                ✅ Kirim Presensi
            </button>
        </div>
    </form>
</div>

<script>
    const video = document.getElementById('video');

    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        });

    navigator.geolocation.getCurrentPosition(position => {
        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;
        document.getElementById('lat_info').innerText = position.coords.latitude;
        document.getElementById('long_info').innerText = position.coords.longitude;
    });

    const now = new Date().toISOString();
    document.getElementById('waktu_presensi').value = now;
    document.getElementById('waktu_info').innerText = new Date().toLocaleString();

    function takePicture() {
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        const imageData = canvas.toDataURL('image/jpeg');
        document.getElementById('photo_data').value = imageData;

        document.getElementById('previewImage').src = imageData;
        document.getElementById('preview').classList.remove('hidden');
    }

    function validateForm() {
        if (!document.getElementById('photo_data').value) {
            alert('Silakan ambil foto terlebih dahulu.');
            return false;
        }
        return true;
    }
</script>
