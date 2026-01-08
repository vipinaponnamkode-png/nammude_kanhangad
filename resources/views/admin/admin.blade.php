@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Articles</p>
                    <h3 class="mb-0">{{ number_format($stats['total_news']) }}</h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-newspaper"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Published</p>
                    <h3 class="mb-0">{{ number_format($stats['published_news']) }}</h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Views</p>
                    <h3 class="mb-0">{{ number_format($stats['total_views']) }}</h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-eye"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Active Alerts</p>
                    <h3 class="mb-0">{{ number_format($stats['active_alerts'] ?? 0) }}</h3>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent News -->
    <div class="col-lg-8">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recent Articles</h5>
                @if(Route::has('admin.news.index'))
                    <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                @else
                    <button class="btn btn-sm btn-outline-secondary" disabled>View All</button>
                @endif
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_news as $article)
                        <tr>
                            <td>
                                <strong>{{ Str::limit($article->title, 40) }}</strong>
                                @if($article->is_breaking)
                                    <span class="badge bg-danger ms-1">Breaking</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $article->category }}</span></td>
                            <td><i class="fas fa-eye text-muted me-1"></i>{{ number_format($article->views) }}</td>
                            <td>
                                @if($article->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $article->created_at->diffForHumans() }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No articles yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Popular News -->
        <div class="table-card mt-4">
            <h5 class="mb-3"><i class="fas fa-fire me-2"></i>Most Popular Articles</h5>
            
            <div class="list-group list-group-flush">
                @forelse($popular_news as $article)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ Str::limit($article->title, 50) }}</strong>
                        <br>
                        <small class="text-muted">
                            <span class="badge bg-info me-1">{{ $article->category }}</span>
                            {{ $article->created_at->format('M d, Y') }}
                        </small>
                    </div>
                    <div class="text-end">
                        <div class="text-primary fw-bold">{{ number_format($article->views) }}</div>
                        <small class="text-muted">views</small>
                    </div>
                </div>
                @empty
                <div class="list-group-item text-center py-4 text-muted">No articles yet</div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="table-card mb-4">
            <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
            
            <div class="d-grid gap-2">
                @if(Route::has('admin.news.create'))
                <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Article
                </a>
                @endif
                @if(Route::has('admin.featured.create'))
                <a href="{{ route('admin.featured.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-star me-2"></i>Add Featured Section
                </a>
                @endif
                @if(Route::has('admin.settings.index'))
                <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-cog me-2"></i>Site Settings
                </a>
                @endif
                <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-success">
                    <i class="fas fa-globe me-2"></i>View Website
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Category Distribution -->
        <div class="table-card">
            <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Articles by Category</h5>
            
            @forelse($category_stats as $stat)
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span>{{ $stat->category }}</span>
                    <strong>{{ $stat->count }}</strong>
                </div>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar" 
                         style="width: {{ ($stat->count / $stats['total_news']) * 100 }}%">
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center py-3">No categories yet</p>
            @endforelse
        </div>
    </div>
</div>

@endsection