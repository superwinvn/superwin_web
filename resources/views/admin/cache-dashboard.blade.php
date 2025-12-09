@extends('layouts.app')

@section('title', 'Cache Management Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database me-2"></i>Cache Management Dashboard
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Cache Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-key"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Keys</span>
                                    <span class="info-box-number" id="total-keys">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-memory"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Memory Usage</span>
                                    <span class="info-box-number" id="memory-usage">Loading...</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Cache Driver</span>
                                    <span class="info-box-number">{{ config('cache.default') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-trash"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Actions</span>
                                    <button class="btn btn-sm btn-danger" onclick="clearCache()">
                                        Clear All Cache
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cache Keys List -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Cache Keys</h3>
                                    <div class="card-tools">
                                        <button class="btn btn-sm btn-primary" onclick="refreshStats()">
                                            <i class="fas fa-sync"></i> Refresh
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="cache-keys-list">
                                        <div class="text-center">
                                            <i class="fas fa-spinner fa-spin"></i> Loading...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cache Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Cache Actions</h3>
                                </div>
                                <div class="card-body">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-success" onclick="warmCache()">
                                            <i class="fas fa-fire"></i> Warm Cache
                                        </button>
                                        <button type="button" class="btn btn-info" onclick="clearProductCache()">
                                            <i class="fas fa-box"></i> Clear Product Cache
                                        </button>
                                        <button type="button" class="btn btn-warning" onclick="clearCategoryCache()">
                                            <i class="fas fa-tags"></i> Clear Category Cache
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="clearBrandCache()">
                                            <i class="fas fa-building"></i> Clear Brand Cache
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function refreshStats() {
    fetch('/admin/cache/stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('total-keys').textContent = data.total_keys || 0;
            document.getElementById('memory-usage').textContent = data.memory_usage || '0 B';
            
            let keysList = '<ul class="list-group">';
            if (data.keys && data.keys.length > 0) {
                data.keys.forEach(key => {
                    keysList += `<li class="list-group-item">${key}</li>`;
                });
            } else {
                keysList += '<li class="list-group-item text-muted">No cache keys found</li>';
            }
            keysList += '</ul>';
            
            document.getElementById('cache-keys-list').innerHTML = keysList;
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading cache stats');
        });
}

function clearCache() {
    if (confirm('Are you sure you want to clear all cache?')) {
        fetch('/admin/cache/clear')
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                refreshStats();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error clearing cache');
            });
    }
}

function warmCache() {
    fetch('/admin/cache/warm')
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            refreshStats();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error warming cache');
        });
}

function clearProductCache() {
    fetch('/admin/cache/clear-products')
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            refreshStats();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing product cache');
        });
}

function clearCategoryCache() {
    fetch('/admin/cache/clear-categories')
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            refreshStats();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing category cache');
        });
}

function clearBrandCache() {
    fetch('/admin/cache/clear-brands')
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            refreshStats();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error clearing brand cache');
        });
}

// Load stats on page load
document.addEventListener('DOMContentLoaded', function() {
    refreshStats();
});
</script>
@endsection
