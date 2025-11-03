<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <div class="rounded bg-primary bg-gradient text-white d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class='bx bx-bar-chart' style="font-size: 20px;"></i>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">View
                                            More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Stok</span>
                            <h3 class="card-title mb-2"><?= $countTotalStock ?></h3>
                            <small class="text-bold fw-semibold">Detail <i class="bx bx-right-arrow-alt"></i></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <div class="rounded bg-info bg-gradient text-white d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class='bx bx-purchase-tag-alt' style="font-size: 20px;"></i>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">View
                                            More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Product</span>
                            <h3 class="card-title mb-2"><?= $countProducts ?></h3>
                            <a href="?page=products"><small class="text-bold fw-semibold">Detail <i
                                        class="bx bx-right-arrow-alt"></i></small></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <div class="rounded bg-warning bg-gradient text-white d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class='bx bx-store-alt' style="font-size: 20px;"></i>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">View
                                            More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Store</span>
                            <h3 class="card-title mb-2">20</h3>
                            <small class="text-bold fw-semibold">Detail <i class="bx bx-right-arrow-alt"></i></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <div class="rounded bg-success bg-gradient text-white d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class='bx bx-chat' style="font-size: 20px;"></i>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                        <a class="dropdown-item" href="javascript:void(0);">View
                                            More</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Order</span>
                            <h3 class="card-title mb-2">50</h3>
                            <small class="text-bold fw-semibold">Detail <i class="bx bx-right-arrow-alt"></i></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Overview -->
    <div class="row">
        <div class="col-md-8 col-lg-8 col-xl-8 order-0 mb-4">
            <div class="card h-screen">
                <div class="card-header mb-5">
                    <ul class="nav nav-pills" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                data-bs-target="#navs-tabs-line-card-income" aria-controls="navs-tabs-line-card-income"
                                aria-selected="true">
                                Graphics Brands has Product
                            </button>
                        </li>
                        <!-- <li class="nav-item">
                            <button type="button" class="nav-link" role="tab">Expenses</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab">Profit</button>
                        </li> -->
                    </ul>
                </div>
                <div class="card-body px-0">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade show active" id="navs-tabs-line-card-income" role="tabpanel">
                            <!-- <div class="d-flex p-4 pt-3">
                                <div class="avatar flex-shrink-0 me-3">
                                    <img src="assets/img/icons/unicons/wallet.png" alt="User" />
                                </div>
                                <div>
                                    <small class="text-muted d-block">Total Balance</small>
                                    <div class="d-flex align-items-center">
                                        <h6 class="mb-0 me-1">Rp459,100,800</h6>
                                        <small class="text-success fw-semibold">
                                            <i class="bx bx-chevron-up"></i>
                                            42.9%
                                        </small>
                                    </div>
                                </div>
                            </div> -->
                            <div id="incomeChart"></div>
                            <div class="d-flex justify-content-start ms-3 pt-4 gap-2">
                                <!-- <div class="flex-shrink-0">
                                <div id="expensesOfWeek"></div>
                            </div> -->
                                <div>
                                    <p class="mb-n1 mt-1">Expenses This Week</p>
                                    <small class="text-muted">Rp30,800,090 less than last week</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-4 col-xl-4 order-0 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between pb-0">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Stock Overviews</h5>
                        <!-- <small class="text-muted"><?= $countTotalStock ?> Total Stock</small> -->
                    </div>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" id="orederStatistics" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
                            <a class="dropdown-item" href="javascript:void(0);">Select All</a>
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                            <a class="dropdown-item" href="javascript:void(0);">Share</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <h2 class="mb-2"><?= $countTotalStock ?></h2>
                            <span>Total Stock</span>
                        </div>
                        <div id="orderStatisticsChart"></div>
                    </div> -->

                    <!-- ====== Tampilan Daftar Produk ====== -->
                    <ul class="p-0 m-0 list-unstyled mt-3">
                        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">

                                <?php
                                // Atur jumlah produk per slide
                                $itemsPerSlide = 2;
                                $totalProducts = count($products);
                                $totalSlides = ceil($totalProducts / $itemsPerSlide);

                                for ($i = 0; $i < $totalSlides; $i++):
                                    $active = ($i === 0) ? 'active' : '';
                                    ?>
                                    <div class="carousel-item <?= $active ?>">
                                        <div class="row justify-content-center">
                                            <?php
                                            $start = $i * $itemsPerSlide;
                                            $slice = array_slice($products, $start, $itemsPerSlide);
                                            foreach ($slice as $product):
                                                ?>
                                                <div class="col-md-4 col-sm-6 mb-4">
                                                    <div class="card border-0 shadow-sm text-center h-100">

                                                        <!-- Gambar besar di atas -->
                                                        <div class="card-img-top d-flex justify-content-center align-items-center"
                                                            style="height: 180px; background-color: #f8f9fa; border-bottom: 1px solid #eee;">
                                                            <a href="?page=products">
                                                                <img src="<?= htmlspecialchars($product['product_photo']) ?>"
                                                                    alt="<?= htmlspecialchars($product['product_name']) ?>"
                                                                    class="p-2"
                                                                    style="max-height: 160px; max-width: 100%; object-fit: contain;">
                                                            </a>
                                                        </div>

                                                        <!-- Informasi produk -->
                                                        <div class="card-body text-center">
                                                            <?php
                                                            $fullName = htmlspecialchars($product['product_name']);
                                                            $shortName = (strlen($product['product_name']) > 15)
                                                                ? htmlspecialchars(substr($product['product_name'], 0, 15)) . '...'
                                                                : $fullName;
                                                            ?>

                                                            <h6 class="card-title mb-1 text-muted" title="<?= $fullName ?>">
                                                                <?= $shortName ?>
                                                            </h6>

                                                            <span class="badge bg-primary">
                                                                <?= htmlspecialchars($product['product_qty']) ?> pcs
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endfor; ?>

                            </div>

                            <!-- Tombol Navigasi -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-primary rounded-circle p-2"
                                    aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>

                            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-primary rounded-circle p-2"
                                    aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</div>