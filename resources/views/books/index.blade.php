@extends('layouts.app')

@section('title', 'My Book List')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h1 class="mb-1">My Book List</h1>
            <p class="mb-0"><strong>Books in collection:</strong> <span data-testid="book-count">{{ $bookCount }}</span></p>
            @auth
                <p class="text-muted small mb-0">Signed in as {{ Auth::user()->name }}</p>
            @endauth
        </div>
        @can('create', App\Models\Book::class)
            <a href="{{ route('books.create') }}" class="btn btn-success btn-sm">+ Add Book</a>
        @endcan
        @cannot('create', App\Models\Book::class)
            <p class="text-muted small">You are viewing this list in read-only mode.</p>
        @endcannot
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="book-filters mb-3">
        <div class="book-filter-search">
            <label for="search" class="visually-hidden">Search books</label>
            <input id="search" name="search" type="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Title, author, or ISBN">
        </div>
        <div class="book-filter-select">
            <label for="author" class="visually-hidden">Author</label>
            <select id="author" name="author" class="form-select form-select-sm">
                <option value="">All authors</option>
                @foreach ($authorOptions as $authorOption)
                    <option value="{{ $authorOption }}" @selected((string) $author === (string) $authorOption)>
                        {{ $authorOption }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="book-filter-select">
            <label for="pages" class="visually-hidden">Pages</label>
            <select id="pages" name="pages" class="form-select form-select-sm">
                <option value="">Any length</option>
                @foreach ($pageOptions as $pageOption)
                    <option value="{{ $pageOption }}" @selected((string) $pages === (string) $pageOption)>
                        {{ $pageOption }} pages
                    </option>
                @endforeach
            </select>
        </div>
        <div class="book-filter-select">
            <label for="genre" class="visually-hidden">Genre</label>
            <select id="genre" name="genre" class="form-select form-select-sm">
                <option value="">All genres</option>
                @foreach ($genreOptions as $genreOption)
                    <option value="{{ $genreOption }}" @selected($genre === $genreOption)>{{ $genreOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="book-filter-select">
            <label for="sort" class="visually-hidden">Sort by</label>
            <select id="sort" name="sort" class="form-select form-select-sm">
                @foreach ($sortOptions as $sortKey => $sortLabel)
                    <option value="{{ $sortKey }}" @selected($sort === $sortKey)>{{ $sortLabel }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="direction" value="{{ $direction }}">
        <div class="book-filter-action">
            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
        </div>
        <div class="book-filter-action">
            <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">Clear</a>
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
                    @if ($books->isNotEmpty())
                        @can('update', $books->first())
                            <th scope="col">Actions</th>
                        @endcan
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>{{ $book->id }}</td>
                        <td><a href="{{ route('books.show', $book) }}">{{ $book->isbn }}</a></td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->genre ?? 'Uncategorized' }}</td>
                        <td>
                            @if ($book->pages >= 300)
                                <strong>{{ $book->pages }} (Long Read)</strong>
                            @else
                                {{ $book->pages }}
                            @endif
                        </td>
                        @can('update', $book)
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    @can('update', $book)
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                                    @endcan
                                    @can('delete', $book)
                                        <form action="{{ route('books.destroy', $book) }}" method="POST"
                                              onsubmit="return confirm('Delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No books match this search and these filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $books->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
@endsection
