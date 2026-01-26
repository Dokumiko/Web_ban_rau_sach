<?php 
    include("../conection.php");

    // --- CẤU HÌNH PHÂN TRANG ---
    $limit = 6; // Số sản phẩm trên 1 trang
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    // [FIX LỖI CHUYỂN TRANG] Xử lý URL động
    $params = $_GET;
    if (!isset($params['act'])) {
        $params['act'] = 'list-product';
    }
    unset($params['page']);
    $base_url = "index.php?" . http_build_query($params) . "&page=";

    // --- XỬ LÝ TÌM KIẾM ---
    $where_clause = "";
    if (isset($_POST['tukhoa']) && !empty($_POST['tukhoa'])) {
        $tukhoa = $_POST['tukhoa'];
        $where_clause = "WHERE TenSanPham LIKE '%".$tukhoa."%'";
    } elseif (isset($_GET['tukhoa']) && !empty($_GET['tukhoa'])) {
         $tukhoa = $_GET['tukhoa'];
         $where_clause = "WHERE TenSanPham LIKE '%".$tukhoa."%'";
    }

    // 1. Đếm tổng số
    $sql_count = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM sanpham $where_clause");
    $row_count = mysqli_fetch_assoc($sql_count);
    $total_records = $row_count['total'];
    $total_pages = ceil($total_records / $limit);

    // 2. Lấy danh sách
    $sql_product = "SELECT * FROM sanpham $where_clause ORDER BY ID_SanPham DESC LIMIT $offset, $limit";
    $query_product = mysqli_query($mysqli, $sql_product);
?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách sản phẩm (Tổng: <?php echo $total_records; ?>)</h5>
            <div class="form-search form-inline">
                <form action="" method="POST">
                    <input type="text" class="form-control form-search" placeholder="Tìm kiếm" name="tukhoa" value="<?php echo isset($tukhoa) ? $tukhoa : ''; ?>">
                    <input type="submit" name="btn-search" value="Tìm kiếm" class="btn btn-primary">
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="tableInfo">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th scope="col">STT</th>
                      <th scope="col">ID</th>
                      <th scope="col" style="width: 20%;">Tên sản phẩm</th> 
                      <th scope="col" style="width: 25%;">Mô tả</th> 
                      <th scope="col">SL</th>
                      <th scope="col">Hình ảnh</th>
                      <th scope="col" style="width: 15%;">Giá & KM</th> <!-- Đổi tên cột -->
                      <th scope="col">Tác vụ</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    if(mysqli_num_rows($query_product) > 0){
                        $i = 0;
                        while ($row = mysqli_fetch_array($query_product)) {
                            $i++;
                            $stt = $offset + $i;
                            
                            // [LOGIC GIÁ]
                            $giaGoc = $row['GiaBan'];
                            $giamGia = isset($row['GiamGia']) ? $row['GiamGia'] : 0;
                            $giaMoi = $giaGoc * (1 - $giamGia/100);
                    ?>
                    <tr>
                      <td class="font-weight-bold"><?php echo $stt; ?></td> 
                      <td><?php echo $row['ID_SanPham'];?></td>  
                      <td><strong><?php echo $row['TenSanPham'];?></strong></td>
                      <td>
                          <div style="max-height: 100px; overflow-y: auto;">
                              <?php echo nl2br($row['MoTa']);?>
                          </div>
                      </td>
                      <td><?php echo $row['SoLuong'];?></td>        
                      <td> 
                          <img style="width: 80px; height: 80px; object-fit: cover; border-radius: 5px;" src="../image/product/<?php echo $row['Img'];?>"/>
                      </td>    
                      
                      <!-- [HIỂN THỊ GIÁ CÓ KHUYẾN MÃI] -->
                      <td>
                        <?php if($giamGia > 0): ?>
                            <div style="font-size: 0.9rem;">
                                <span style="text-decoration: line-through; color: #888;"><?php echo number_format($giaGoc);?> đ</span>
                                <span class="badge badge-danger ml-1">-<?php echo $giamGia;?>%</span>
                            </div>
                            <div class="text-danger font-weight-bold" style="font-size: 1.1rem;">
                                <?php echo number_format($giaMoi);?> đ
                            </div>
                        <?php else: ?>
                            <span class="font-weight-bold"><?php echo number_format($giaGoc);?> đ</span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <a class="btn btn-sm btn-info mb-1" href="views/suaSanPham.php?id=<?php echo $row['ID_SanPham'];?>">Sửa</a>
                        <br>
                        <a class="btn btn-sm btn-danger" href="views/deleteProduct.php?id_pro=<?php echo $row['ID_SanPham'];?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a> 
                      </td>   
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted py-3">Không tìm thấy sản phẩm nào.</td></tr>';
                    }
                    ?>
                  </tbody> 
                </table>
            </div>

            <!-- THANH PHÂN TRANG -->
            <?php if($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . '1'; ?>">Đầu</a>
                    </li>
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page-1); ?>">Trước</a>
                    </li>

                    <?php 
                    $start_p = max(1, $page - 2);
                    $end_p = min($total_pages, $page + 2);
                    for($i = $start_p; $i <= $end_p; $i++): 
                    ?>
                        <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                            <a class="page-link" href="<?php echo $base_url . $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page+1); ?>">Sau</a>
                    </li>
                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . $total_pages; ?>">Cuối</a>
                    </li>
                </ul>
                <div class="text-center text-muted small mt-2">
                    Trang <?php echo $page; ?> / <?php echo $total_pages; ?>
                </div>
            </nav>
            <?php endif; ?>

        </div>
    </div>
</div>