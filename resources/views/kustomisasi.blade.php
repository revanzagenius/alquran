<x-app-layout>
    <div class="bg-gray-50 min-h-screen">
        <!-- Header -->
        <div class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <a href="/produk" class="text-green-800 hover:text-green-600 flex items-center text-sm mr-6">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Produk
                        </a>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Kustomisasi Al-Quran</h1>
                    <div class="flex items-center space-x-4">
                        <button id="saveDesign" class="bg-green-800 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                            Simpan Desain
                        </button>
                        <button id="previewDesign" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                            Preview
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex h-screen">
            <!-- Left Sidebar - Tools -->
            <div class="w-80 bg-white border-r border-gray-200 p-4 overflow-y-auto">
                <div class="space-y-6">
                    <!-- Templates -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Template Cover</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="loadTemplate('classic')">
                                <div class="w-full h-16 bg-gradient-to-br from-green-800 to-green-600 rounded mb-1 flex items-center justify-center text-white text-xs font-bold">CLASSIC</div>
                                <span class="text-xs text-center block">Classic</span>
                            </button>
                            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="loadTemplate('modern')">
                                <div class="w-full h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded mb-1 flex items-center justify-center text-white text-xs font-bold">MODERN</div>
                                <span class="text-xs text-center block">Modern</span>
                            </button>
                            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="loadTemplate('elegant')">
                                <div class="w-full h-16 bg-gradient-to-br from-yellow-600 to-orange-600 rounded mb-1 flex items-center justify-center text-white text-xs font-bold">ELEGANT</div>
                                <span class="text-xs text-center block">Elegant</span>
                            </button>
                            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="loadTemplate('islamic')">
                                <div class="w-full h-16 bg-gradient-to-br from-emerald-600 to-teal-600 rounded mb-1 flex items-center justify-center text-white text-xs font-bold">ISLAMIC</div>
                                <span class="text-xs text-center block">Islamic</span>
                            </button>
                        </div>
                    </div>

                    <!-- Layout Options -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Layout Buku</h3>
                        <div class="space-y-2">
                            <button class="w-full p-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-left" onclick="setLayout('portrait')">
                                <div class="flex items-center">
                                    <div class="w-8 h-12 bg-gray-300 rounded mr-3"></div>
                                    <span class="text-sm">Portrait (A4)</span>
                                </div>
                            </button>
                            <button class="w-full p-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-left" onclick="setLayout('landscape')">
                                <div class="flex items-center">
                                    <div class="w-12 h-8 bg-gray-300 rounded mr-3"></div>
                                    <span class="text-sm">Landscape</span>
                                </div>
                            </button>
                            <button class="w-full p-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-left" onclick="setLayout('square')">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gray-300 rounded mr-3"></div>
                                    <span class="text-sm">Square</span>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- Text Tools -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Teks</h3>
                        <div class="space-y-3">
                            <button class="w-full text-left p-3 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addText()">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Tambah Teks
                                </div>
                            </button>

                            <!-- Font Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Font</label>
                                <select id="fontSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="Arial">Arial</option>
                                    <option value="Times New Roman">Times New Roman</option>
                                    <option value="Courier New">Courier New</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Verdana">Verdana</option>
                                    <option value="Amiri">Amiri (Arabic)</option>
                                    <option value="Scheherazade">Scheherazade (Arabic)</option>
                                </select>
                            </div>

                            <!-- Font Size -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font</label>
                                <input type="range" id="fontSize" min="12" max="72" value="24" class="w-full">
                                <span id="fontSizeValue" class="text-sm text-gray-600">24px</span>
                            </div>

                            <!-- Text Color -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Warna Teks</label>
                                <input type="color" id="textColor" value="#000000" class="w-full h-10 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    </div>

                    <!-- Image Tools -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Gambar</h3>
                        <div class="space-y-3">
                            <button class="w-full text-left p-3 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addImage()">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Tambah Gambar
                                </div>
                            </button>

                            <input type="file" id="imageInput" accept="image/*" class="hidden" onchange="handleImageUpload(event)">
                        </div>
                    </div>

                    <!-- Shape Tools -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bentuk</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <button class="p-3 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addShape('rectangle')">
                                <svg class="h-6 w-6 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                <span class="text-xs text-center block mt-1">Kotak</span>
                            </button>
                            <button class="p-3 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addShape('circle')">
                                <svg class="h-6 w-6 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs text-center block mt-1">Lingkaran</span>
                            </button>
                        </div>
                    </div>

                    <!-- Background -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Latar Belakang</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Warna Latar</label>
                                <input type="color" id="bgColor" value="#ffffff" class="w-full h-10 border border-gray-300 rounded-lg">
                            </div>
                            <button class="w-full p-2 border border-gray-300 rounded-lg hover:bg-gray-50" onclick="addBackgroundImage()">
                                Tambah Gambar Latar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center - Canvas Area -->
            <div class="flex-1 bg-gray-100 p-4">
                <div class="bg-white rounded-lg shadow-lg h-full relative">
                    <canvas id="designCanvas" class="w-full h-full border border-gray-300"></canvas>
                </div>
            </div>

            <!-- Right Sidebar - Layers & Properties -->
            <div class="w-80 bg-white border-l border-gray-200 p-4 overflow-y-auto">
                <!-- Layers Panel -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-gray-900">Layers</h3>
                        <button onclick="clearCanvas()" class="text-red-600 hover:text-red-800 text-sm">Clear All</button>
                    </div>
                    <div id="layersList" class="space-y-2 max-h-40 overflow-y-auto">
                        <!-- Layers will be populated here -->
                    </div>
                </div>

                <!-- Properties Panel -->
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-900">Properti</h3>

                    <!-- Position -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Posisi X</label>
                        <input type="number" id="posX" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="0">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Posisi Y</label>
                        <input type="number" id="posY" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="0">
                    </div>

                    <!-- Size -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lebar</label>
                        <input type="number" id="width" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="100">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi</label>
                        <input type="number" id="height" class="w-full border border-gray-300 rounded-lg px-3 py-2" value="100">
                    </div>

                    <!-- Rotation -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rotasi</label>
                        <input type="range" id="rotation" min="0" max="360" value="0" class="w-full">
                        <span id="rotationValue" class="text-sm text-gray-600">0°</span>
                    </div>

                    <!-- Opacity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transparansi</label>
                        <input type="range" id="opacity" min="0" max="100" value="100" class="w-full">
                        <span id="opacityValue" class="text-sm text-gray-600">100%</span>
                    </div>

                    <!-- Delete Button -->
                    <div>
                        <button id="deleteElement" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium" onclick="deleteSelectedElement()">
                            Hapus Elemen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let canvas, ctx;
        let selectedElement = null;
        let elements = [];
        let isDragging = false;
        let dragStartX, dragStartY;
        let currentLayout = 'portrait';

        // Initialize canvas
        function initCanvas() {
            canvas = document.getElementById('designCanvas');
            ctx = canvas.getContext('2d');

            // Set canvas size
            function resizeCanvas() {
                const container = canvas.parentElement;
                canvas.width = container.clientWidth - 40;
                canvas.height = container.clientHeight - 40;
                setLayout(currentLayout);
            }

            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            // Event listeners
            canvas.addEventListener('mousedown', startDrag);
            canvas.addEventListener('mousemove', drag);
            canvas.addEventListener('mouseup', endDrag);
            canvas.addEventListener('click', selectElement);

            // Initialize properties controls
            initPropertiesControls();

            // Draw initial canvas
            drawCanvas();
            updateLayersList();
        }

        // Set layout
        function setLayout(layout) {
            currentLayout = layout;
            const container = canvas.parentElement;

            switch(layout) {
                case 'portrait':
                    canvas.width = container.clientWidth - 40;
                    canvas.height = (canvas.width * 1.414); // A4 ratio
                    break;
                case 'landscape':
                    canvas.width = container.clientWidth - 40;
                    canvas.height = (canvas.width * 0.707); // A4 landscape ratio
                    break;
                case 'square':
                    canvas.width = container.clientWidth - 40;
                    canvas.height = canvas.width;
                    break;
            }

            drawCanvas();
        }

        // Load template
        function loadTemplate(template) {
            elements = [];

            switch(template) {
                case 'classic':
                    elements = [
                        {
                            type: 'text',
                            text: 'AL-QURAN',
                            x: canvas.width / 2,
                            y: canvas.height / 2 - 50,
                            font: 'Times New Roman',
                            fontSize: 48,
                            color: '#1f2937',
                            width: 200,
                            height: 60,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now()
                        },
                        {
                            type: 'text',
                            text: 'القرآن الكريم',
                            x: canvas.width / 2,
                            y: canvas.height / 2 + 20,
                            font: 'Amiri',
                            fontSize: 36,
                            color: '#059669',
                            width: 200,
                            height: 50,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now() + 1
                        }
                    ];
                    document.getElementById('bgColor').value = '#fef3c7';
                    break;

                case 'modern':
                    elements = [
                        {
                            type: 'text',
                            text: 'QURAN',
                            x: canvas.width / 2,
                            y: canvas.height / 2 - 30,
                            font: 'Arial',
                            fontSize: 42,
                            color: '#ffffff',
                            width: 150,
                            height: 50,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now()
                        },
                        {
                            type: 'shape',
                            shapeType: 'rectangle',
                            x: canvas.width / 2 - 100,
                            y: canvas.height / 2 - 60,
                            width: 200,
                            height: 120,
                            color: '#3b82f6',
                            rotation: 0,
                            opacity: 1,
                            id: Date.now() + 1
                        }
                    ];
                    document.getElementById('bgColor').value = '#1e293b';
                    break;

                case 'elegant':
                    elements = [
                        {
                            type: 'text',
                            text: 'Al-Quran',
                            x: canvas.width / 2,
                            y: canvas.height / 2 - 40,
                            font: 'Georgia',
                            fontSize: 44,
                            color: '#92400e',
                            width: 180,
                            height: 55,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now()
                        },
                        {
                            type: 'shape',
                            shapeType: 'rectangle',
                            x: canvas.width / 2 - 120,
                            y: canvas.height / 2 - 70,
                            width: 240,
                            height: 140,
                            color: '#fbbf24',
                            rotation: 0,
                            opacity: 0.3,
                            id: Date.now() + 1
                        }
                    ];
                    document.getElementById('bgColor').value = '#fefce8';
                    break;

                case 'islamic':
                    elements = [
                        {
                            type: 'text',
                            text: 'القرآن الكريم',
                            x: canvas.width / 2,
                            y: canvas.height / 2 - 30,
                            font: 'Scheherazade',
                            fontSize: 46,
                            color: '#ffffff',
                            width: 200,
                            height: 60,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now()
                        },
                        {
                            type: 'shape',
                            shapeType: 'circle',
                            x: canvas.width / 2 - 80,
                            y: canvas.height / 2 - 80,
                            width: 160,
                            height: 160,
                            color: '#059669',
                            rotation: 0,
                            opacity: 0.8,
                            id: Date.now() + 1
                        }
                    ];
                    document.getElementById('bgColor').value = '#064e3b';
                    break;
            }

            drawCanvas();
            updateLayersList();
        }

        // Add text element
        function addText() {
            const text = prompt('Masukkan teks:');
            if (text) {
                const element = {
                    type: 'text',
                    text: text,
                    x: 100,
                    y: 100,
                    font: document.getElementById('fontSelect').value,
                    fontSize: parseInt(document.getElementById('fontSize').value),
                    color: document.getElementById('textColor').value,
                    width: 200,
                    height: 50,
                    rotation: 0,
                    opacity: 1,
                    id: Date.now()
                };
                elements.push(element);
                drawCanvas();
                updateLayersList();
            }
        }

        // Add image element
        function addImage() {
            document.getElementById('imageInput').click();
        }

        function handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        const element = {
                            type: 'image',
                            image: img,
                            x: 100,
                            y: 100,
                            width: img.width,
                            height: img.height,
                            rotation: 0,
                            opacity: 1,
                            id: Date.now()
                        };
                        elements.push(element);
                        drawCanvas();
                        updateLayersList();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        // Add shape
        function addShape(type) {
            const element = {
                type: 'shape',
                shapeType: type,
                x: 100,
                y: 100,
                width: 100,
                height: 100,
                color: '#000000',
                rotation: 0,
                opacity: 1,
                id: Date.now()
            };
            elements.push(element);
            drawCanvas();
            updateLayersList();
        }

        // Update layers list
        function updateLayersList() {
            const layersList = document.getElementById('layersList');
            layersList.innerHTML = '';

            elements.forEach((element, index) => {
                const layerItem = document.createElement('div');
                layerItem.className = 'flex items-center justify-between p-2 border border-gray-200 rounded-lg hover:bg-gray-50';
                layerItem.onclick = () => selectElementById(element.id);

                const layerName = element.type === 'text' ? element.text :
                                element.type === 'image' ? 'Gambar' :
                                element.shapeType === 'rectangle' ? 'Kotak' : 'Lingkaran';

                layerItem.innerHTML = `
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-gray-300 rounded mr-2"></div>
                        <span class="text-sm">${layerName}</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <button onclick="moveLayer(${index}, -1)" class="text-gray-500 hover:text-gray-700" ${index === 0 ? 'disabled' : ''}>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                            </svg>
                        </button>
                        <button onclick="moveLayer(${index}, 1)" class="text-gray-500 hover:text-gray-700" ${index === elements.length - 1 ? 'disabled' : ''}>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <button onclick="deleteElementById(${element.id})" class="text-red-500 hover:text-red-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                `;

                layersList.appendChild(layerItem);
            });
        }

        // Move layer up/down
        function moveLayer(index, direction) {
            const newIndex = index + direction;
            if (newIndex >= 0 && newIndex < elements.length) {
                const temp = elements[index];
                elements[index] = elements[newIndex];
                elements[newIndex] = temp;
                drawCanvas();
                updateLayersList();
            }
        }

        // Delete element by ID
        function deleteElementById(id) {
            elements = elements.filter(element => element.id !== id);
            if (selectedElement && selectedElement.id === id) {
                selectedElement = null;
            }
            drawCanvas();
            updateLayersList();
        }

        // Delete selected element
        function deleteSelectedElement() {
            if (selectedElement) {
                deleteElementById(selectedElement.id);
                selectedElement = null;
                updatePropertiesPanel();
            }
        }

        // Select element by ID
        function selectElementById(id) {
            selectedElement = elements.find(element => element.id === id);
            updatePropertiesPanel();
        }

        // Clear canvas
        function clearCanvas() {
            if (confirm('Yakin ingin menghapus semua elemen?')) {
                elements = [];
                selectedElement = null;
                drawCanvas();
                updateLayersList();
                updatePropertiesPanel();
            }
        }

        // Draw canvas
        function drawCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Draw background
            const bgColor = document.getElementById('bgColor').value;
            ctx.fillStyle = bgColor;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // Draw elements
            elements.forEach(element => {
                ctx.save();
                ctx.globalAlpha = element.opacity;

                if (element.type === 'text') {
                    ctx.font = `${element.fontSize}px ${element.font}`;
                    ctx.fillStyle = element.color;
                    ctx.textAlign = 'center';
                    ctx.fillText(element.text, element.x, element.y);
                } else if (element.type === 'image') {
                    ctx.drawImage(element.image, element.x, element.y, element.width, element.height);
                } else if (element.type === 'shape') {
                    ctx.fillStyle = element.color;
                    if (element.shapeType === 'rectangle') {
                        ctx.fillRect(element.x, element.y, element.width, element.height);
                    } else if (element.shapeType === 'circle') {
                        ctx.beginPath();
                        ctx.arc(element.x + element.width/2, element.y + element.height/2, element.width/2, 0, 2 * Math.PI);
                        ctx.fill();
                    }
                }

                ctx.restore();
            });
        }

        // Drag and drop functionality
        function startDrag(e) {
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Check if clicking on an element
            for (let i = elements.length - 1; i >= 0; i--) {
                const element = elements[i];
                if (x >= element.x && x <= element.x + element.width &&
                    y >= element.y && y <= element.y + element.height) {
                    selectedElement = element;
                    isDragging = true;
                    dragStartX = x - element.x;
                    dragStartY = y - element.y;
                    updatePropertiesPanel();
                    break;
                }
            }
        }

        function drag(e) {
            if (isDragging && selectedElement) {
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                selectedElement.x = x - dragStartX;
                selectedElement.y = y - dragStartY;

                updatePropertiesPanel();
                drawCanvas();
            }
        }

        function endDrag() {
            isDragging = false;
        }

        function selectElement(e) {
            if (!isDragging) {
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                for (let i = elements.length - 1; i >= 0; i--) {
                    const element = elements[i];
                    if (x >= element.x && x <= element.x + element.width &&
                        y >= element.y && y <= element.y + element.height) {
                        selectedElement = element;
                        updatePropertiesPanel();
                        break;
                    }
                }
            }
        }

        // Properties panel
        function initPropertiesControls() {
            document.getElementById('fontSize').addEventListener('input', function() {
                document.getElementById('fontSizeValue').textContent = this.value + 'px';
                if (selectedElement && selectedElement.type === 'text') {
                    selectedElement.fontSize = parseInt(this.value);
                    drawCanvas();
                }
            });

            document.getElementById('textColor').addEventListener('change', function() {
                if (selectedElement && selectedElement.type === 'text') {
                    selectedElement.color = this.value;
                    drawCanvas();
                }
            });

            document.getElementById('rotation').addEventListener('input', function() {
                document.getElementById('rotationValue').textContent = this.value + '°';
                if (selectedElement) {
                    selectedElement.rotation = parseInt(this.value);
                    drawCanvas();
                }
            });

            document.getElementById('opacity').addEventListener('input', function() {
                document.getElementById('opacityValue').textContent = this.value + '%';
                if (selectedElement) {
                    selectedElement.opacity = parseInt(this.value) / 100;
                    drawCanvas();
                }
            });
        }

        function updatePropertiesPanel() {
            if (selectedElement) {
                document.getElementById('posX').value = Math.round(selectedElement.x);
                document.getElementById('posY').value = Math.round(selectedElement.y);
                document.getElementById('width').value = selectedElement.width;
                document.getElementById('height').value = selectedElement.height;
                document.getElementById('rotation').value = selectedElement.rotation;
                document.getElementById('opacity').value = Math.round(selectedElement.opacity * 100);
            }
        }

        // Save design
        document.getElementById('saveDesign').addEventListener('click', function() {
            const designData = {
                elements: elements,
                canvas: {
                    width: canvas.width,
                    height: canvas.height,
                    backgroundColor: document.getElementById('bgColor').value,
                    layout: currentLayout
                }
            };

            // Save to session via AJAX
            fetch('/kustomisasi/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    design_data: JSON.stringify(designData),
                    product_id: 1 // Default product ID
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Desain berhasil disimpan!');
                } else {
                    alert('Gagal menyimpan desain: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan desain');
            });
        });

        // Preview design
        document.getElementById('previewDesign').addEventListener('click', function() {
            // Create a temporary canvas for preview
            const previewCanvas = document.createElement('canvas');
            const previewCtx = previewCanvas.getContext('2d');
            previewCanvas.width = canvas.width;
            previewCanvas.height = canvas.height;

            // Draw the same content
            previewCtx.fillStyle = document.getElementById('bgColor').value;
            previewCtx.fillRect(0, 0, previewCanvas.width, previewCanvas.height);

            elements.forEach(element => {
                previewCtx.save();
                previewCtx.globalAlpha = element.opacity;

                if (element.type === 'text') {
                    previewCtx.font = `${element.fontSize}px ${element.font}`;
                    previewCtx.fillStyle = element.color;
                    previewCtx.textAlign = 'center';
                    previewCtx.fillText(element.text, element.x, element.y);
                } else if (element.type === 'image') {
                    previewCtx.drawImage(element.image, element.x, element.y, element.width, element.height);
                } else if (element.type === 'shape') {
                    previewCtx.fillStyle = element.color;
                    if (element.shapeType === 'rectangle') {
                        previewCtx.fillRect(element.x, element.y, element.width, element.height);
                    } else if (element.shapeType === 'circle') {
                        previewCtx.beginPath();
                        previewCtx.arc(element.x + element.width/2, element.y + element.height/2, element.width/2, 0, 2 * Math.PI);
                        previewCtx.fill();
                    }
                }

                previewCtx.restore();
            });

            // Show preview in modal
            showPreviewModal(previewCanvas.toDataURL());
        });

        // Show preview modal
        function showPreviewModal(imageData) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg p-6 max-w-4xl max-h-full overflow-auto">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Preview Desain</h3>
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-gray-500 hover:text-gray-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex justify-center">
                        <img src="${imageData}" alt="Preview" class="max-w-full h-auto border border-gray-300 rounded">
                    </div>
                    <div class="mt-4 flex justify-end space-x-2">
                        <button onclick="downloadImage('${imageData}', 'design-preview.png')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Download
                        </button>
                        <button onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                            Tutup
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        // Download image
        function downloadImage(dataUrl, filename) {
            const link = document.createElement('a');
            link.download = filename;
            link.href = dataUrl;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', initCanvas);
    </script>
</x-app-layout>
