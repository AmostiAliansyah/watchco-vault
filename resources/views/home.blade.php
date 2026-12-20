<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Collection - WATCHCO VAULT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    
    <style>
        body {
            background-color: #030303;
            color: #ffffff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        /* Navbar */
        .navbar-custom {
            background-color: #030303;
            padding: 15px 40px;
            border-bottom: 1px solid #141313;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .logo-text {
            color: #d4af37;
            font-weight: bold;
            letter-spacing: 2px;
            font-size: 1rem;
            text-decoration: none;
        }
        .logo-text span { color: #787272; }
        .nav-links a {
            color: #888;
            text-decoration: none;
            font-size: 0.8rem;
            letter-spacing: 1px;
            margin-left: 30px;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
        }
        .nav-links a:hover { color: #d4af37; }
        .nav-links iconify-icon { margin-right: 6px; font-size: 1.1rem; }

        /* Header Section */
        .header-section {
            margin-top: 60px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
        }
        .header-title-box {
            border-left: 2px solid #d4af37;
            padding-left: 20px;
        }
        .main-title {
            font-family: 'Times New Roman', serif;
            font-style: italic;
            font-size: 2.8rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .subtitle {
            color: #777;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            margin: 0;
        }

        /* Search, Filter & Sort Bar */
        .filter-controls {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .search-box {
            position: relative;
            width: 220px;
        }
        .search-box input, .sort-select {
            background-color: #111;
            border: 1px solid #222;
            color: #fff;
            padding: 10px 15px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .search-box input {
            width: 100%;
            padding-left: 38px;
        }
        .search-box input:focus, .sort-select:focus {
            outline: none;
            border-color: #d4af37;
        }
        .search-box iconify-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            font-size: 1.2rem;
        }
        .btn-reset {
            color: #d4af37;
            border: 1px solid #333;
            background: #111;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 0.8rem;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-reset:hover {
            border-color: #d4af37;
            color: #fff;
        }

        /* Watch Cards */
        .watch-card {
            background-color: #141313;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #1a1a1a;
            transition: 0.3s;
            cursor: pointer;
            height: 100%;
        }
        .watch-card:hover {
            border-color: #d4af37;
            transform: translateY(-5px);
        }
        .image-wrapper {
            background-color: #1a1a1a;
            padding: 30px 20px;
            text-align: center;
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .image-wrapper img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .card-details { padding: 20px; }
        .brand-text {
            color: #d4af37;
            font-size: 0.65rem;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .model-text {
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #fff;
            margin-bottom: 8px;
        }
        .price-text {
            color: #999;
            font-size: 0.8rem;
        }

        /* Efek transisi halus saat AJAX loading */
        #watch-container.loading {
            opacity: 0.4;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        /* Custom Dark Pagination */
        .pagination .page-link {
            background-color: #111;
            border-color: #222;
            color: #d4af37;
        }
        .pagination .page-item.active .page-link {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #030303;
            font-weight: bold;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #0a0a0a;
            border-color: #1a1a1a;
            color: #555;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <a href="/" class="logo-text">WATCHCO<span>VAULT</span></a>
        <div class="nav-links">
            @if(auth()->user()->role === 'verified')
                <span style="display: inline-flex; align-items: center; gap: 4px; color: #d4af37; border: 1px solid #d4af37; padding: 3px 8px; font-size: 0.65rem; letter-spacing: 1px; vertical-align: middle;">
                    <iconify-icon icon="fluent:checkmark-starburst-16-filled"></iconify-icon>
                    VERIFIED COLLECTOR
                </span>
            @elseif(auth()->user()->role === 'admin')
                <span style="display: inline-flex; align-items: center; color: #d4af37; border: 1px solid #d4af37; padding: 3px 8px; font-size: 0.65rem; letter-spacing: 1px; vertical-align: middle;">
                    VAULT CURATOR
                </span>
            @else
                <span style="display: inline-flex; align-items: center; color: #888; border: 1px solid #444; padding: 3px 8px; font-size: 0.65rem; letter-spacing: 1px; vertical-align: middle;">
                    STANDARD MEMBER
                </span>
            @endif
            <a href="/profile"><iconify-icon icon="fluent:person-16-regular"></iconify-icon> My Profile</a>
            <a href="/logout"><iconify-icon icon="fluent:arrow-exit-20-regular"></iconify-icon> Exit</a>
        </div>
    </nav>

    <div class="container" style="max-width: 1000px;">
        <!-- Header, Search, Filter & Sort -->
        <div class="header-section">
            <div class="header-title-box">
                <h1 class="main-title">The Master Collection</h1>
                <p class="subtitle" style="font-weight: 600;">Curated exclusively for our distinguished members.</p>
            </div>

            <form id="filter-form" action="/home" method="GET" class="filter-controls">
                <div class="search-box">
                    <iconify-icon icon="fluent:search-16-regular"></iconify-icon>
                    <input type="text" id="search-input" name="search" value="{{ request('search') }}" placeholder="Search brand or model..." autocomplete="off">
                </div>

                <select name="brand" id="brand-select" class="sort-select">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                            {{ $brand }}
                        </option>
                    @endforeach
                </select>

                <select name="movement" id="movement-select" class="sort-select">
                    <option value="">All Movements</option>
                    @foreach($movements as $mov)
                        <option value="{{ $mov }}" {{ request('movement') == $mov ? 'selected' : '' }}>
                            {{ $mov }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" id="sort-select" class="sort-select">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Sort: Latest</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Brand: A - Z</option>
                </select>

                <button type="button" id="btn-reset" class="btn-reset" style="{{ request('search') || request('brand') || request('movement') || (request('sort') && request('sort') != 'latest') ? '' : 'display:none;' }}">
                    Reset
                </button>
            </form>
        </div>

        <!-- Container Konten Dinamis AJAX -->
        <div id="watch-container">
            @include('_watch_list')
        </div>
    </div>

    <!-- jQuery CDN + Script AJAX Live Search, Filter & Pagination -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            let debounceTimer;

            function toggleResetButton() {
                const hasFilter = $('#search-input').val().trim() !== '' ||
                                  $('#brand-select').val() !== '' ||
                                  $('#movement-select').val() !== '' ||
                                  $('#sort-select').val() !== 'latest';
                if (hasFilter) {
                    $('#btn-reset').fadeIn(150);
                } else {
                    $('#btn-reset').fadeOut(150);
                }
            }

            function fetchWatches(url) {
                const targetUrl = url || '/home';
                const formData = url ? {} : $('#filter-form').serialize();

                $('#watch-container').addClass('loading');

                $.ajax({
                    url: targetUrl,
                    type: 'GET',
                    data: formData,
                    success: function (response) {
                        $('#watch-container').html(response.html).removeClass('loading');
                        $('#total-count').text(response.total);
                        toggleResetButton();
                    },
                    error: function () {
                        $('#watch-container').removeClass('loading');
                    }
                });
            }

            // 1. Live Search saat mengetik (jeda 300ms biar tidak spam server)
            $('#search-input').on('keyup', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    fetchWatches();
                }, 300);
            });

            // Cegah form submit reload jika user menekan Enter di kotak search
            $('#filter-form').on('submit', function (e) {
                e.preventDefault();
                fetchWatches();
            });

            // 2. Filter Brand, Movement & Sorting langsung jalan tanpa reload
            $('#brand-select, #movement-select, #sort-select').on('change', function () {
                fetchWatches();
            });

            // 3. Tombol Reset tanpa reload
            $('#btn-reset').on('click', function () {
                $('#search-input').val('');
                $('#brand-select').val('');
                $('#movement-select').val('');
                $('#sort-select').val('latest');
                fetchWatches();
            });

            // 4. Klik Pagination tanpa reload halaman
            $(document).on('click', '#watch-container .pagination a', function (e) {
                e.preventDefault();
                const pageUrl = $(this).attr('href');
                if (pageUrl) {
                    fetchWatches(pageUrl);
                    $('html, body').animate({ scrollTop: $('.header-section').offset().top - 20 }, 200);
                }
            });
        });
    </script>

</body>
</html>