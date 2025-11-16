@extends('layouts.app')
@section('title', 'Galeri — Nexora')
@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 50%, #1a1a1a 100%); color: #ffffff; min-height: 100vh; position: relative; overflow: hidden;">
    <!-- Background Pattern -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgdmlld0JveD0iMCAwIDYwIDYwIj48cGF0aCBmaWxsPSJub25lIiBzdHJva2U9IiMzMzMzMzMiIHN0cm9rZS1vcGFjaXR5PSIwLjEiIHN0cm9rZS13aWR0aD0iMSIgZD0iTTAgMGg2MHY2MEgweiIvPjwvc3ZnPg=='); opacity: 0.3; z-index: 0;"></div>
    <div class="container-fluid px-4 px-md-5" style="position: relative; z-index: 1;">
        <div class="mb-5 ps-2">
            <div class="d-flex align-items-center mb-3">
                <h1 class="h2 fw-bold mb-0" style="color: #ffffff; letter-spacing: -0.5px;">GALERI</h1>
            </div>
            <!-- Search Bar -->
            <div class="mt-4 mb-5">
                <form id="searchForm" onsubmit="return false;">
                    <div class="search-container position-relative">
                        <span class="search-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </span>
                        <input type="text" 
                               id="gallerySearch" 
                               class="form-control ps-5 py-3" 
                               placeholder="Cari foto atau kategori..."
                               style="border-radius: 30px; background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff; backdrop-filter: blur(10px); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);"
                               autocomplete="off">
                    </div>
                </form>
            </div>
        </div>

        <!-- Loading Indicator -->
        <!-- Category Filters -->
        <div class="mb-5 d-flex flex-wrap gap-3 ps-2" id="category-filters">
            @php
                // Get current filter from URL
                $currentFilter = request('kategori', 'all');
                
                // Get unique categories from photos
                $categories = [];
                if (!empty($photos) && count($photos)) {
                    foreach ($photos as $photo) {
                        if ($photo->category) {
                            $slug = \Illuminate\Support\Str::slug($photo->category->name);
                            $categories[$slug] = $photo->category->name;
                        }
                    }
                }
                
                // Add default categories if none found
                if (empty($categories)) {
                    $categories = [
                        'olahraga' => 'Olahraga',
                        'komputer' => 'Komputer',
                        'fotografer' => 'Fotografer',
                        'belajar' => 'Belajar',
                        'ekstra' => 'Ekstra Kulikuler'
                    ];
                }
            @endphp
            
            <a href="{{ route('galeri') }}" 
               class="btn-filter {{ $currentFilter === 'all' ? 'active' : '' }}" 
               data-filter="all">
                <span class="btn-text">Semua</span>
            </a>
            
            @foreach($categories as $slug => $name)
                <a href="{{ route('galeri', ['kategori' => $slug]) }}" 
                   class="btn-filter {{ $currentFilter === $slug ? 'active' : '' }}" 
                   data-filter="{{ $slug }}">
                    <span class="btn-text">{{ $name }}</span>
                </a>
            @endforeach
        </div>

        <style>
            /* Gallery Styles */
            .gallery-masonry {
            column-count: 4;
            column-gap: 2rem;
            margin: 0 auto;
            padding: 0 1rem;
            width: 100%;
            max-width: 1800px;
        }

            
            .gallery-item {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
                display: inline-block;
                width: 100%;
                margin-bottom: 2rem;
                break-inside: avoid;
                page-break-inside: avoid;
                border-radius: 16px;
                overflow: hidden;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                animation: fadeUp 0.6s ease both;
                position: relative;
                cursor: pointer;
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .gallery-item::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(102, 16, 242, 0.1));
                z-index: 1;
                opacity: 0;
                transition: opacity 0.4s ease;
            }
            
            .gallery-item:hover::before {
                opacity: 1;
            }
            
            .gallery-item img {
                width: 100%;
                height: auto;
                display: block;
                transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                z-index: 0;
                position: relative;
            }
            
            .gallery-item .gallery-content {
                padding: 1.25rem;
                background: rgba(0, 0, 0, 0.3);
                backdrop-filter: blur(10px);
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                position: relative;
                z-index: 2;
            }
            
            .gallery-item:hover { 
                transform: translateY(-8px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            }
            
            .gallery-item:hover img {
                transform: scale(1.08);
            }
            
            .gallery-item .gallery-content .small {
                color: #ffffff;
                font-weight: 500;
                font-size: 0.95rem;
            }
            
            @keyframes fadeUp{ 
                from{ 
                    opacity: 0; 
                    transform: translateY(20px); 
                } 
                to{ 
                    opacity: 1; 
                    transform: translateY(0); 
                } 
            }
            
            .gallery-item:nth-child(1){ animation-delay:.05s } 
            .gallery-item:nth-child(2){ animation-delay:.1s } 
            .gallery-item:nth-child(3){ animation-delay:.15s } 
            .gallery-item:nth-child(4){ animation-delay:.2s }
            .gallery-item:nth-child(5){ animation-delay:.25s } 
            .gallery-item:nth-child(6){ animation-delay:.3s } 
            .gallery-item:nth-child(7){ animation-delay:.35s } 
            .gallery-item:nth-child(8){ animation-delay:.4s }
            .gallery-item:nth-child(9){ animation-delay:.45s } 
            .gallery-item:nth-child(10){ animation-delay:.5s } 
            .gallery-item:nth-child(11){ animation-delay:.55s } 
            .gallery-item:nth-child(12){ animation-delay:.6s }
            
            /* Filter Button Styles */
            .btn-filter {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                border-radius: 30px;
                background-color: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: rgba(255, 255, 255, 0.8);
                font-weight: 500;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                z-index: 1;
            }
            
            .btn-filter::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #0d6efd, #6610f2);
                z-index: -1;
                transition: all 0.3s ease;
                opacity: 0;
                transform: scale(0.8);
            }
            
            .btn-filter:hover {
                color: #ffffff;
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2);
            }
            
            .btn-filter:hover::before {
                opacity: 1;
                transform: scale(1);
            }
            
            .btn-filter.active {
                color: #ffffff;
                background: linear-gradient(135deg, #0d6efd, #6610f2);
                border-color: transparent;
                box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
            }
            
            .btn-filter.active::before {
                opacity: 0;
            }
            
            /* Search Bar Styles */
            .search-container {
                position: relative;
                max-width: 600px;
                margin: 0 auto;
            }
            
            .search-icon {
                position: absolute;
                left: 22px;
                top: 50%;
                transform: translateY(-50%);
                color: rgba(255, 255, 255, 0.6);
                z-index: 10;
                transition: color 0.3s ease;
            }
            
            #gallerySearch {
                padding-left: 3rem;
                transition: all 0.3s ease;
                height: 54px;
                font-size: 1rem;
            }
            
            #gallerySearch:focus {
                background-color: rgba(255, 255, 255, 0.12) !important;
                box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
                border-color: rgba(255, 255, 255, 0.3) !important;
            }
            
            .search-container:focus-within .search-icon {
                color: #0d6efd;
            }
            
            #gallerySearch::placeholder {
                color: rgba(255, 255, 255, 0.5);
            }
            
            /* Modal/Lightbox Styles */
            .image-modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.95);
                backdrop-filter: blur(5px);
                animation: fadeIn 0.4s ease;
            }
            
            .modal-content {
                margin: auto;
                display: block;
                max-width: 90%;
                max-height: 85%;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                border-radius: 12px;
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.7);
                object-fit: contain;
                animation: zoomIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            }
            
            .modal-caption {
                margin: auto;
                display: block;
                width: 80%;
                max-width: 700px;
                text-align: center;
                color: #fff;
                padding: 20px 0;
                position: absolute;
                bottom: 30px;
                left: 0;
                right: 0;
                background: rgba(0, 0, 0, 0.6);
                backdrop-filter: blur(10px);
                border-radius: 12px;
                padding: 20px;
                max-width: 80%;
                margin: 0 auto;
            }
            
            .modal-caption h3 {
                margin-bottom: 10px;
                font-weight: 600;
            }
            
            .close-modal {
                position: absolute;
                top: 80px;
                right: 40px;
                color: #fff;
                font-size: 40px;
                font-weight: 300;
                cursor: pointer;
                z-index: 1001;
                width: 50px;
                height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
            }
            
            .close-modal:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: rotate(90deg);
            }
            
            .modal-nav {
                position: absolute;
                top: 50%;
                width: 100%;
                display: flex;
                justify-content: space-between;
                z-index: 1001;
                transform: translateY(-50%);
            }
            
            .modal-nav button {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                color: white;
                border: none;
                border-radius: 50%;
                width: 60px;
                height: 60px;
                font-size: 24px;
                cursor: pointer;
                margin: 0 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
            }
            
            .modal-nav button:hover {
                background: rgba(13, 110, 253, 0.7);
                transform: scale(1.1);
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            @keyframes zoomIn {
                from { 
                    opacity: 0;
                    transform: translate(-50%, -50%) scale(0.8);
                }
                to { 
                    opacity: 1;
                    transform: translate(-50%, -50%) scale(1);
                }
            }
            
            /* Responsive adjustments */
            @media (max-width: 1200px) {
                .gallery-masonry {
                    column-count: 3;
                    padding: 0 1.5rem;
                }
            }
            
            @media (max-width: 992px) {
                .gallery-masonry {
                    column-count: 2;
                    padding: 0 1.5rem;
                }
            }
            
            @media (max-width: 768px) {
                .gallery-masonry {
                    column-count: 1;
                    padding: 0 1rem;
                }
                
                .gallery-item {
                    margin-bottom: 1.5rem;
                }
                
                .modal-content {
                    max-width: 95%;
                    max-height: 80%;
                }
                
                .close-modal {
                    top: 70px;
                    right: 20px;
                    font-size: 30px;
                    width: 40px;
                    height: 40px;
                }
                
                .modal-nav button {
                    width: 50px;
                    height: 50px;
                    font-size: 20px;
                    margin: 0 15px;
                }
                
                .modal-caption {
                    bottom: 20px;
                    padding: 15px;
                    max-width: 90%;
                }
            }
            
            @media (max-width: 576px) {
                .btn-filter {
                    padding: 0.6rem 1.2rem;
                    font-size: 0.9rem;
                }
                
                #gallerySearch {
                    height: 48px;
                    font-size: 0.95rem;
                }
                
                .search-icon {
                    left: 18px;
                }
                
                .close-modal {
                    top: 60px;
                }
            }
        </style>

        <!-- Modal/Lightbox for Image Display -->
        <div id="imageModal" class="image-modal">
            <span class="close-modal">&times;</span>
            <div class="modal-nav">
                <button id="prevBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                    </svg>
                </button>
                <button id="nextBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                    </svg>
                </button>
            </div>
            <img class="modal-content" id="modalImage">
            <div class="modal-caption" id="modalCaption"></div>
        </div>

        <!-- Masonry: Foto yang tersimpan -->
        @php
            // Filter photos based on current category
            $filteredPhotos = $photos;
            if (request()->has('kategori') && request('kategori') !== 'all') {
                $currentCategory = request('kategori');
                $filteredPhotos = $photos->filter(function($photo) use ($currentCategory) {
                    return $photo->category && 
                           \Illuminate\Support\Str::slug($photo->category->name) === $currentCategory;
                });
            }
        @endphp

        @if(!empty($filteredPhotos) && $filteredPhotos->count())
            <div class="mb-4 fw-semibold text-muted ps-2" style="opacity: 0.8; font-size: 1.05rem;">
                @if(request()->has('kategori') && request('kategori') !== 'all')
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                        {{ $filteredPhotos->count() }} foto dalam kategori "{{ $categories[request('kategori')] ?? request('kategori') }}"
                    </span>
                @else
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                        Menampilkan Semua Foto ({{ $filteredPhotos->count() }})
                    </span>
                @endif
            </div>
            <section class="gallery-masonry" id="gallery">
                @foreach($filteredPhotos as $p)
                    <div class="gallery-item" 
                         data-category="{{ $p->category ? \Illuminate\Support\Str::slug($p->category->name) : 'umum' }}"
                         data-src="{{ asset($p->image_path) }}"
                         data-title="{{ $p->title }}"
                         data-description="{{ $p->description ?? '' }}">
                        <img 
                            src="{{ asset($p->image_path) }}" 
                            alt="{{ $p->title }}"
                            loading="lazy"
                            onload="this.parentNode.style.height='auto';"
                            class="gallery-image"
                        >
                        <div class="gallery-content">
                            <div class="small text-truncate" title="{{ $p->title }}">{{ $p->title }}</div>
                        </div>
                    </div>
                @endforeach
            </section>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-image" viewBox="0 0 16 16" style="opacity: 0.3;">
                        <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                        <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L2.002 12V3a1 1 0 0 1 1-1h12z"/>
                    </svg>
                </div>
                <h4 class="text-muted mb-3">Tidak ada foto yang ditemukan</h4>
                @if(request()->has('kategori') && request('kategori') !== 'all')
                    <a href="{{ route('galeri') }}" class="btn px-4 py-2" style="background: linear-gradient(135deg, #0d6efd, #6610f2); color: white; border-radius: 30px; border: none; box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);">Tampilkan Semua Foto</a>
                @endif
            </div>
        @endif
        
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Show loading indicator when a filter is clicked
                const filterLinks = document.querySelectorAll('#category-filters a');
                const loadingIndicator = document.getElementById('loading-indicator');
                
                filterLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        // Don't prevent default for 'Semua' link
                        if (this.getAttribute('data-filter') !== 'all') {
                            loadingIndicator.style.display = 'block';
                            document.body.style.cursor = 'wait';
                        }
                    });
                });
                
                // Hide loading indicator when page is fully loaded
                window.addEventListener('load', function() {
                    loadingIndicator.style.display = 'none';
                    document.body.style.cursor = 'default';
                });
                
                // Image Modal Functionality
                const modal = document.getElementById('imageModal');
                const modalImg = document.getElementById('modalImage');
                const modalCaption = document.getElementById('modalCaption');
                const closeBtn = document.querySelector('.close-modal');
                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');
                
                // Get all gallery items
                const galleryItems = document.querySelectorAll('.gallery-item');
                let currentImageIndex = 0;
                const imagesArray = Array.from(galleryItems);
                
                // Open modal when gallery item is clicked
                galleryItems.forEach((item, index) => {
                    item.addEventListener('click', function() {
                        currentImageIndex = index;
                        showModal();
                    });
                });
                
                // Function to show modal with current image
                function showModal() {
                    const currentItem = imagesArray[currentImageIndex];
                    const imgSrc = currentItem.getAttribute('data-src');
                    const title = currentItem.getAttribute('data-title');
                    const description = currentItem.getAttribute('data-description');
                    
                    modal.style.display = 'block';
                    
                    // Create a new image to get natural dimensions
                    const tempImg = new Image();
                    tempImg.onload = function() {
                        modalImg.src = imgSrc;
                        modalCaption.innerHTML = `<h3>${title}</h3><p>${description}</p>`;
                    };
                    tempImg.src = imgSrc;
                    
                    // Disable body scroll
                    document.body.style.overflow = 'hidden';
                }
                
                // Close modal
                closeBtn.addEventListener('click', function() {
                    modal.style.display = 'none';
                    // Enable body scroll
                    document.body.style.overflow = 'auto';
                });
                
                // Navigate to previous image
                prevBtn.addEventListener('click', function() {
                    currentImageIndex = (currentImageIndex - 1 + imagesArray.length) % imagesArray.length;
                    showModal();
                });
                
                // Navigate to next image
                nextBtn.addEventListener('click', function() {
                    currentImageIndex = (currentImageIndex + 1) % imagesArray.length;
                    showModal();
                });
                
                // Close modal when clicking outside the image
                window.addEventListener('click', function(event) {
                    if (event.target === modal) {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }
                });
                
                // Keyboard navigation
                document.addEventListener('keydown', function(event) {
                    if (modal.style.display === 'block') {
                        if (event.key === 'Escape') {
                            modal.style.display = 'none';
                            document.body.style.overflow = 'auto';
                        } else if (event.key === 'ArrowLeft') {
                            currentImageIndex = (currentImageIndex - 1 + imagesArray.length) % imagesArray.length;
                            showModal();
                        } else if (event.key === 'ArrowRight') {
                            currentImageIndex = (currentImageIndex + 1) % imagesArray.length;
                            showModal();
                        }
                    }
                });
            });
        </script>
    </div>
<script>

// Fungsi untuk melakukan pencarian
function performSearch() {
    const searchTerm = document.getElementById('gallerySearch').value.toLowerCase().trim();
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    galleryItems.forEach(item => {
        // Dapatkan judul dan kategori
        const titleElement = item.querySelector('.gallery-content .small');
        const title = titleElement ? titleElement.textContent.toLowerCase() : '';
        const category = item.getAttribute('data-category') || '';
        
        // Cek kecocokan
        const isMatch = title.includes(searchTerm) || 
                        category.toLowerCase().includes(searchTerm);
        
        // Tampilkan/sembunyikan item
        item.style.display = isMatch ? 'inline-block' : 'none';
    });
}

// Inisialisasi saat dokumen siap
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('gallerySearch');
    
    if (searchInput) {
        // Pencarian saat mengetik
        searchInput.addEventListener('input', performSearch);
        
        // Pencarian saat menekan Enter
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch();
            }
        });
        
        // Pencarian saat halaman dimuat dengan parameter URL
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = urlParams.get('q');
        if (searchQuery) {
            searchInput.value = searchQuery;
            performSearch();
        }
    }
});
</script>

@endpush

@endsection