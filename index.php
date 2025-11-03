<?php
session_start();
session_regenerate_id(true);
require_once 'components/bootstrap.php';
require_once 'db/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    session_destroy();
    header('Location: pages/auth/login.php');
    exit;
}

// require_once $_SESSION["dir_root"] . "../db/koneksi.php";
$site_root = $_SESSION["site_root"];

$sql = db()->prepare("SELECT * FROM users");
$sql->execute();
$result = $sql->fetchAll(PDO::FETCH_ASSOC);

$sql = db()->prepare("SELECT p.*, c.category_name, b.brand_name FROM products p JOIN categories c ON p.category_id = c.id JOIN brands b ON p.brand_id = b.id ORDER BY p.id ASC");
$sql->execute();
$products = $sql->fetchAll(PDO::FETCH_ASSOC);

$prodJson = json_encode($products);

$countProducts = count($products);

$countTotalStock = array_sum(array_column($products, 'product_qty'));

// Paginate on dashboard home
// ====== Konfigurasi Pagination ======
// $limit = 5; // jumlah produk per halaman
// $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
// $page = max($page, 1); // minimal halaman 1
// $offset = ($page - 1) * $limit;

// // ====== Ambil Data Produk ======
// $sql = db()->prepare("
//     SELECT 
//         p.id,
//         p.product_name,
//         p.product_photo,
//         p.product_qty,
//         c.category_name
//     FROM ujk.products p
//     LEFT JOIN ujk.categories c ON c.id = p.category_id
//     ORDER BY p.id DESC
//     LIMIT :limit OFFSET :offset
// ");
// $sql->bindValue(':limit', $limit, PDO::PARAM_INT);
// $sql->bindValue(':offset', $offset, PDO::PARAM_INT);
// $sql->execute();
// $productsOverview = $sql->fetchAll(PDO::FETCH_ASSOC);

// // ====== Hitung Total Produk ======
// $totalQuery = db()->query("SELECT COUNT(*) AS total FROM ujk.products");
// $totalProducts = $totalQuery->fetch(PDO::FETCH_ASSOC)['total'];
// $totalPages = ceil($totalProducts / $limit);

$sql = db()->prepare("SELECT * FROM categories");
$sql->execute();
$categories = $sql->fetchAll(PDO::FETCH_ASSOC);

$sql = db()->prepare("SELECT * FROM brands");
$sql->execute();
$brands = $sql->fetchAll(PDO::FETCH_ASSOC);

// generate product code like: PO/2025/09/13/0001 and sequence resets each day
$dateSegment = date('Y/m/d');   // used in visible purchase_order
$dbDateSegment = date('Ymd');   // used for predictable LIKE pattern (no slashes)

$stmt = db()->prepare("SELECT product_code FROM products WHERE product_code LIKE :like ORDER BY product_code DESC LIMIT 1");
$stmt->execute([':like' => 'PR/' . $dateSegment . '/%']);
$last = $stmt->fetch(PDO::FETCH_ASSOC);

if ($last && isset($last['product_code'])) {
    // expected format segments: PO/YYYY/MM/DD/NNNN
    $parts = explode('/', $last['product_code']);
    $lastSeq = intval(end($parts));
    $nextSeq = $lastSeq + 1;
} else {
    $nextSeq = 1;
}

$generatePurchaseOrder = 'PR/' . $dateSegment . '/' . sprintf('%03d', $nextSeq);

// Helper: format number as Indonesian Rupiah
function format_rupiah($amount, $withSymbol = true, $decimals = 0): string
{
    if ($amount === null || $amount === '') {
        return $withSymbol ? 'Rp 0' : '0';
    }

    // allow strings that contain numbers (e.g. "1.000,00" or "1000")
    $number = (float) str_replace([',', ' '], ['', ''], $amount);
    $negative = $number < 0;
    $number = abs($number);

    // Indonesian format: thousands separator '.' and decimal separator ','
    $formatted = number_format($number, $decimals, ',', '.');
    $result = ($withSymbol ? 'Rp ' : '') . $formatted;

    return $negative ? '-' . $result : $result;
}

// Short alias for common use (no decimals, include symbol)
function rupiah($amount): string
{
    return format_rupiah($amount, true, 0);
}
?>
<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/"
    data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <script>
        const base_url = "<?= $site_root ?>"; // auto-set by PHP
        // console.log(base_url);
    </script>
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Penjualan Elektronik</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- JQUERY CSS -->
    <script src="js/jquery-3.7.1.min.js"></script>

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="assets/js/config.js"></script>
    <script src="js/setUsers.js"></script>
    <script src="js/setProducts.js"></script>
    <script src="js/setCategories.js"></script>
    <script src="js/setBrands.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php include 'layouts/sidebar.php'; ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php include 'layouts/navbar.php'; ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <section class="section">
                        <?php
                        if (isset($_GET['page'])) {
                            if (file_exists('pages/' . $_GET['page'] . ".php")) {
                                include_once 'pages/' . $_GET['page'] . ".php";
                            }
                        } else {
                            include 'pages/home.php'; // default page
                        }
                        ?>
                        <!-- / Content -->
                    </section>
                </div>
                <!-- / Content -->

                <!-- Footer -->
                <footer class="content-footer footer bg-footer-theme">
                    <?php include 'layouts/footer.php'; ?>
                </footer>
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- <div class="buy-now">
        <a href="https://themeselection.com/products/sneat-bootstrap-html-admin-template/" target="_blank"
            class="btn btn-danger btn-buy-now">Upgrade to Pro</a>
    </div> -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->
    <!-- <script src="assets/js/dashboards-analytics.js"></script> -->
    <script>
        // Income Chart - Area chart
        // --------------------------------------------------------------------
        document.addEventListener("DOMContentLoaded", function () {
            const incomeChartEl = document.querySelector('#incomeChart')

            async function loadBrandData() {
                try {
                    const response = await fetch(base_url + '/crud/charts/getBrands.php')
                    const data = await response.json()

                    if (data.error) {
                        console.error('API error:', data.error)
                        return
                    }

                    if (!data.length) {
                        console.warn('No data available')
                        incomeChartEl.innerHTML = '<p>No data to display</p>'
                        return
                    }

                    const productCounts = data.map((item) => Number(item.product_count))
                    const brandNames = data.map((item) => item.brand_name)

                    // Define colors and styling variables (adjust or replace with your own config)
                    const primaryColor = '#1E90FF' // Your primary color
                    const whiteColor = '#FFFFFF'
                    const borderColor = '#EEE'
                    const axisColor = '#888'
                    const shadeColor = 'light' // 'light' or 'dark', ApexCharts shading mode

                    const incomeChartConfig = {
                        series: [
                            {
                                data: productCounts,
                            },
                        ],
                        chart: {
                            height: 215,
                            parentHeightOffset: 0,
                            parentWidthOffset: 0,
                            toolbar: {
                                show: false,
                            },
                            type: 'area',
                        },
                        dataLabels: {
                            enabled: false,
                        },
                        stroke: {
                            width: 2,
                            curve: 'smooth',
                        },
                        legend: {
                            show: false,
                        },
                        markers: {
                            size: 6,
                            colors: 'transparent',
                            strokeColors: 'transparent',
                            strokeWidth: 4,
                            discrete: [
                                {
                                    fillColor: whiteColor,
                                    seriesIndex: 0,
                                    dataPointIndex: productCounts.length - 1, // last data point marker
                                    strokeColor: primaryColor,
                                    strokeWidth: 2,
                                    size: 6,
                                    radius: 8,
                                },
                            ],
                            hover: {
                                size: 7,
                            },
                        },
                        colors: [primaryColor],
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: shadeColor,
                                shadeIntensity: 0.6,
                                opacityFrom: 0.5,
                                opacityTo: 0.25,
                                stops: [0, 95, 100],
                            },
                        },
                        grid: {
                            borderColor: borderColor,
                            strokeDashArray: 3,
                            padding: {
                                top: -20,
                                bottom: -8,
                                left: -10,
                                right: 8,
                            },
                        },
                        xaxis: {
                            categories: brandNames,
                            axisBorder: {
                                show: false,
                            },
                            axisTicks: {
                                show: false,
                            },
                            labels: {
                                style: {
                                    fontSize: '13px',
                                    colors: axisColor,
                                },
                            },
                        },
                        yaxis: {
                            labels: {
                                show: true,
                                style: {
                                    colors: axisColor,
                                    fontSize: '12px',
                                },
                            },
                            min: 0,
                            max: Math.max(...productCounts) + 5,
                            tickAmount: 4,
                        },
                    }

                    if (typeof incomeChartEl !== 'undefined' && incomeChartEl !== null) {
                        const incomeChart = new ApexCharts(incomeChartEl, incomeChartConfig)
                        incomeChart.render()
                    }
                } catch (error) {
                    console.error('Failed to fetch or render chart data', error)
                    incomeChartEl.innerHTML = '<p>Failed to load chart data.</p>'
                }
            }

            loadBrandData()
        });
    </script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>