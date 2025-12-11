<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products - PlasticWear</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ========== GLOBAL STYLES ========== */
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
            border: 1px solid #e0e6ed;
            position: relative;
            overflow: hidden;
        }
        
        /* Subtle texture overlay */
        .admin-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(76, 175, 80, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(33, 150, 243, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        /* HEADER SECTION */
        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        
        .header-section h1 {
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: -1px;
            color: #2c3e50;
            margin-bottom: 10px;
            background: linear-gradient(90deg, #2c3e50, #4a6572);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .header-section .subtitle {
            color: #7f8c8d;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
            font-weight: 500;
        }
        
        /* SEPARATOR */
        .separator {
            height: 2px;
            background: linear-gradient(90deg, transparent, #e0e6ed, transparent);
            margin: 30px 0;
            position: relative;
            z-index: 1;
        }
        
        /* ADMIN HEADER */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .admin-header h2 {
            font-weight: 700;
            font-size: 1.9rem;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        /* BUTTONS */
        .btn-custom {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.25);
            letter-spacing: 0.5px;
        }
        
        .btn-custom:hover {
            background: linear-gradient(135deg, #43A047 0%, #1B5E20 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.35);
            color: white;
        }
        
        /* NAVIGATION BAR */
        .nav-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            position: relative;
            z-index: 1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .nav-link {
            color: #4a6572;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 10px;
            transition: all 0.3s ease;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }
        
        .nav-link:hover {
            background: #e3f2fd;
            color: #1976d2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.15);
        }
        
        .nav-link.active {
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            color: white;
            border: none;
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.3);
        }
        
        /* LOGOUT BUTTON */
        .logout-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            margin-left: auto;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.25);
        }
        
        .logout-btn:hover {
            background: linear-gradient(135deg, #ff4757 0%, #ff2e43 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.35);
        }
        
        /* PRODUCT TABLE */
        .product-img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 8px;
            border: 1px solid #e0e0e0;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .table-container {
            background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
            border-radius: 16px;
            padding: 0;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }
        
        .table {
            margin: 0;
            border-radius: 16px;
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #2c3e50 0%, #4a6572 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 18px 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f4f8;
        }
        
        .table tbody tr:nth-child(even) {
            background: #fafbfc;
        }
        
        .table tbody tr:nth-child(odd) {
            background: white;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f0ff 100%);
            transform: translateX(8px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* ACTION BUTTONS */
        .action-btns {
            display: flex;
            gap: 10px;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ffa726 0%, #ff9800 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(255, 167, 38, 0.25);
            letter-spacing: 0.5px;
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(255, 152, 0, 0.35);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.25);
            letter-spacing: 0.5px;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #ff4757 0%, #ff2e43 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(255, 71, 87, 0.35);
        }
        
        /* NO PRODUCTS SECTION */
        .no-products {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 20px;
            border: 2px dashed #cbd5e1;
            margin: 30px 0;
            position: relative;
            z-index: 1;
        }
        
        .no-products-icon {
            font-size: 4.5rem;
            color: #cbd5e1;
            margin-bottom: 20px;
            display: block;
            opacity: 0.7;
        }
        
        /* PRICE STYLING */
        .price-cell {
            font-weight: 800;
            font-size: 1.2rem;
            color: #2e7d32;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        /* ALERTS */
        .alert {
            border-radius: 14px;
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            padding: 16px 24px;
            position: relative;
            z-index: 1;
            border-left: 5px solid;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-left-color: #4CAF50;
            color: #1b5e20;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border-left-color: #f44336;
            color: #c62828;
        }
        
        /* CARD EFFECT FOR CONTENT */
        .content-card {
            background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .admin-container {
                padding: 20px;
                border-radius: 16px;
            }
            
            .nav-bar {
                flex-direction: column;
                gap: 10px;
                padding: 15px;
            }
            
            .logout-btn {
                margin-left: 0;
                width: 100%;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px;
            }
            
            .action-btns {
                flex-direction: column;
                width: 100%;
            }
            
            .btn-edit, .btn-delete {
                width: 100%;
                text-align: center;
                padding: 12px;
            }
            
            .header-section h1 {
                font-size: 2.2rem;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #cbd5e1 0%, #94a3b8 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Navigation -->
        <div class="nav-bar">
            <a href="{{ route('plasticwear.admin.products.index') }}" class="nav-link active">
                Products Management
            </a>
            <a href="{{ route('plasticwear.home') }}" class="nav-link">
                View Website
            </a>
            <form action="{{ route('plasticwear.admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </div>
        
        <!-- Header Section -->
        <div class="header-section">
            <h1>PlasticWear Admin</h1>
            <p class="subtitle">Manage your collection of eco-friendly recycled plastic products</p>
        </div>
        
        <div class="separator"></div>
        
        <!-- Admin Header with Add Button -->
        <div class="admin-header">
            <h2>Product Management</h2>
            <a href="{{ route('plasticwear.admin.products.create') }}" class="btn-custom">
                Add New Product
            </a>
        </div>
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <!-- Products Table -->
        @if($products->count() > 0)
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="90">Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th width="130">Price</th>
                                <th width="200">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        @php
                                            $imageSrc = '';
                                            
                                            if (strpos($product->image, 'products/') === 0) {
                                                $imageSrc = asset('storage/' . $product->image);
                                            }
                                            elseif ($product->image && file_exists(public_path('images/' . $product->image))) {
                                                $imageSrc = asset('images/' . $product->image);
                                            }
                                            else {
                                                $colors = ['4CAF50', '2196F3', 'FF9800', '9C27B0', 'F44336'];
                                                $color = $colors[array_rand($colors)];
                                                $imageSrc = "https://via.placeholder.com/300x200/{$color}/FFFFFF?text=" . 
                                                           urlencode(substr($product->name, 0, 15));
                                            }
                                        @endphp
                                        
                                        <img src="{{ $imageSrc }}" 
                                             class="product-img" 
                                             alt="{{ $product->name }}"
                                             onerror="this.src='https://via.placeholder.com/75x75/cccccc/666666?text=Img'">
                                    </td>
                                    <td>
                                        <strong style="color: #2c3e50;">{{ $product->name }}</strong>
                                    </td>
                                    <td style="color: #5a6c7d;">
                                        {{ Str::limit($product->description, 70) }}
                                    </td>
                                    <td class="price-cell">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('plasticwear.admin.products.edit', $product->id) }}" 
                                               class="btn-edit">
                                                Edit
                                            </a>
                                            
                                            <form action="{{ route('plasticwear.admin.products.destroy', $product->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="no-products">
                <span class="no-products-icon">📦</span>
                <h4 class="text-muted mb-3" style="color: #64748b !important;">No products found</h4>
                <p class="text-muted mb-4" style="color: #94a3b8 !important;">Start by adding your first eco-friendly product</p>
                <a href="{{ route('plasticwear.admin.products.create') }}" 
                   class="btn-custom">
                    Add First Product
                </a>
            </div>
        @endif
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Add smooth hover effects
        document.querySelectorAll('.table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });
        
        // Add subtle animation to buttons on load
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn-custom, .btn-edit, .btn-delete');
            buttons.forEach(btn => {
                btn.style.opacity = '0';
                btn.style.transform = 'translateY(10px)';
                
                setTimeout(() => {
                    btn.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    btn.style.opacity = '1';
                    btn.style.transform = 'translateY(0)';
                }, 200);
            });
        });
    </script>
</body>
</html>