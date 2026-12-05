<?php $__env->startSection('title', 'My Book List'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h1 class="mb-1">My Book List</h1>
            <p class="mb-0"><strong>Books in collection:</strong> <span data-testid="book-count"><?php echo e($bookCount); ?></span></p>
            <?php if(auth()->guard()->check()): ?>
                <p class="text-muted small mb-0">Signed in as <?php echo e(Auth::user()->name); ?></p>
            <?php endif; ?>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Book::class)): ?>
            <a href="<?php echo e(route('books.create')); ?>" class="btn btn-success btn-sm">+ Add Book</a>
        <?php endif; ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('create', App\Models\Book::class)): ?>
            <p class="text-muted small">You are viewing this list in read-only mode.</p>
        <?php endif; ?>
    </div>

    <form method="GET" action="<?php echo e(route('books.index')); ?>" class="book-filters mb-3">
        <div class="book-filter-search">
            <label for="search" class="visually-hidden">Search books</label>
            <input id="search" name="search" type="search" value="<?php echo e($search); ?>" class="form-control form-control-sm"
                   placeholder="Title, author, or ISBN">
        </div>
        <div class="book-filter-select">
            <label for="author" class="visually-hidden">Author</label>
            <select id="author" name="author" class="form-select form-select-sm">
                <option value="">All authors</option>
                <?php $__currentLoopData = $authorOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $authorOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($authorOption); ?>" <?php if((string) $author === (string) $authorOption): echo 'selected'; endif; ?>>
                        <?php echo e($authorOption); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="book-filter-select">
            <label for="pages" class="visually-hidden">Pages</label>
            <select id="pages" name="pages" class="form-select form-select-sm">
                <option value="">Any length</option>
                <?php $__currentLoopData = $pageOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pageOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pageOption); ?>" <?php if((string) $pages === (string) $pageOption): echo 'selected'; endif; ?>>
                        <?php echo e($pageOption); ?> pages
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="book-filter-select">
            <label for="genre" class="visually-hidden">Genre</label>
            <select id="genre" name="genre" class="form-select form-select-sm">
                <option value="">All genres</option>
                <?php $__currentLoopData = $genreOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $genreOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($genreOption); ?>" <?php if($genre === $genreOption): echo 'selected'; endif; ?>><?php echo e($genreOption); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="book-filter-select">
            <label for="sort" class="visually-hidden">Sort by</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                <?php $__currentLoopData = $sortOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sortKey => $sortLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sortKey); ?>" <?php if($sort === $sortKey): echo 'selected'; endif; ?>><?php echo e($sortLabel); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <input type="hidden" name="direction" value="<?php echo e($direction); ?>">
        <div class="book-filter-action">
            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        </div>
        <div class="book-filter-action">
            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary btn-sm">Clear</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle book-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">ID</th>
                    <th scope="col">ISBN</th>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Genre</th>
                    <th scope="col">Pages</th>
                    <?php if($books->isNotEmpty()): ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $books->first())): ?>
                            <th scope="col">Actions</th>
                        <?php endif; ?>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($books->firstItem() + $loop->index); ?></td>
                        <td><?php echo e($book->id); ?></td>
                        <td><a href="<?php echo e(route('books.show', $book)); ?>"><?php echo e($book->isbn); ?></a></td>
                        <td><?php echo e($book->title); ?></td>
                        <td><?php echo e($book->author); ?></td>
                        <td><?php echo e($book->genre ?? 'Uncategorized'); ?></td>
                        <td>
                            <?php if($book->pages >= 300): ?>
                                <strong><?php echo e($book->pages); ?> (Long Read)</strong>
                            <?php else: ?>
                                <?php echo e($book->pages); ?>

                            <?php endif; ?>
                        </td>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $book)): ?>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $book)): ?>
                                        <a href="<?php echo e(route('books.edit', $book)); ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $book)): ?>
                                        <form action="<?php echo e(route('books.destroy', $book)); ?>" method="POST"
                                              onsubmit="return confirm('Delete this record?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7">No books match this search and these filters.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($books->appends(request()->except('page'))->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\regal\Downloads\robinqua-itrackb4-lab14-Quijano-Robin-main\robinqua-itrackb4-lab14-Quijano-Robin-main\resources\views/books/index.blade.php ENDPATH**/ ?>