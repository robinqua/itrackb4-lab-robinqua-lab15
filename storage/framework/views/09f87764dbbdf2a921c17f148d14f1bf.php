<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'My Site'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
            font-size: .9rem;
        }

        .library-navbar .container-fluid {
            max-width: 1100px;
        }

        .library-navbar .navbar-brand {
            font-size: 1rem;
        }

        .library-main {
            max-width: 960px;
        }

        .library-content,
        .library-footer {
            max-width: 860px;
            margin-inline: auto;
        }

        .library-content h1 {
            font-size: 1.65rem;
        }

        .book-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .4rem;
        }

        .book-filter-search {
            flex: 2 1 200px;
            min-width: 200px;
        }

        .book-filter-select {
            flex: 1 1 116px;
            min-width: 116px;
        }

        .book-filter-action {
            flex: 0 0 auto;
        }

        .book-table {
            font-size: .85rem;
        }

        .book-table thead th {
            font-size: .8rem;
            white-space: nowrap;
        }

        .library-footer {
            border-top: 1px solid #dee2e6;
            padding-top: .75rem;
        }

        @media (max-width: 575.98px) {
            .book-filter-search {
                flex-basis: 100%;
            }
        }
    </style>
</head>
<body>

    <header class="mb-4">
        <?php echo $__env->make('partials._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </header>

    <main class="container library-main">
        <div class="library-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="container library-footer text-muted mt-5 mb-3">
        <p>Robin Quijano</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\Users\regal\Downloads\robinqua-itrackb4-lab14-Quijano-Robin-main\robinqua-itrackb4-lab14-Quijano-Robin-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>