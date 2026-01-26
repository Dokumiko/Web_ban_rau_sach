<?php 
    // Nếu file này được include từ admin/index.php thì có thể đã có connection
    // Nhưng thêm dòng này để đảm bảo biến $mysqli tồn tại
    include_once("../conection.php");

    // --- CẤU HÌNH PHÂN TRANG ---
    $limit = 10; // Số khách hàng hiển thị trên 1 trang
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    // [FIX URL] Giữ nguyên tham số 'act' khi chuyển trang
    $params = $_GET;
    if (!isset($params['act'])) {
        $params['act'] = 'list-user'; // Tên action mặc định cho trang này
    }
    unset($params['page']); // Xóa page cũ
    $base_url = "index.php?" . http_build_query($params) . "&page=";

    // 1. Đếm tổng số thành viên
    $sql_count = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM thanhvien");
    $row_count = mysqli_fetch_assoc($sql_count);
    $total_records = $row_count['total'];
    $total_pages = ceil($total_records / $limit);

    // 2. Lấy danh sách thành viên cho trang hiện tại (Sắp xếp ID tăng dần ASC)
    $sql_Customer = "SELECT * FROM thanhvien ORDER BY ID_ThanhVien ASC LIMIT $offset, $limit";
    $query_Customer = mysqli_query($mysqli, $sql_Customer);
?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách Khách hàng</h5>
            <span class="badge badge-primary">Tổng: <?php echo $total_records; ?> thành viên</span>
        </div>
        <div class="card-body">
        
            <!-- [MỚI] Thêm class table-fixed và width cố định -->
            <style>
                .table-fixed { table-layout: fixed; width: 100%; }
                .table-fixed td, .table-fixed th { word-wrap: break-word; vertical-align: middle; }
            </style>

            <table class="table table-striped table-checkall table-fixed">
                <thead>
                    <tr>
                        <th scope="col" style="width: 7%;">STT</th>
                        <th scope="col" style="width: 15%;">Họ và tên</th>
                        <th scope="col" style="width: 25%;">Địa chỉ</th>
                        <th scope="col" style="width: 13%;">SĐT</th>
                        <th scope="col" style="width: 13%;">Ngày ĐK</th>
                        
                        <th scope="col" style="width: 19%;">Email</th>
                        <th scope="col" style="width: 8%;">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($query_Customer) > 0){
                        $i = 0;
                        while($row_Customer = mysqli_fetch_array($query_Customer)){
                            $i++;
                            // Tính STT liên tục qua các trang
                            $stt = $offset + $i;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $stt; ?></th>
                        <td><?php echo $row_Customer['HoVaTen']; ?></td>
                        <td><?php echo $row_Customer['DiaChi']; ?></td>
                        <td><?php echo $row_Customer['SoDienThoai']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row_Customer['NgayDangKi'])); ?></td>
                        
                        <td style="word-break: break-all;"><?php echo $row_Customer['Email']; ?></td>
                        <td>
                            <a href="views/fixUser.php?id=<?php echo $row_Customer['ID_ThanhVien']?>" class="btn btn-success btn-sm rounded-0 text-white" type="button" data-toggle="tooltip" data-placement="top" title="Sửa"><i class="fa fa-edit"></i></a>
                            <a href="views/deleteUser.php?id=<?php echo $row_Customer['ID_ThanhVien']?>" class="btn btn-danger btn-sm rounded-0 text-white" type="button" data-toggle="tooltip" data-placement="top" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa thành viên này?');"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted">Không có thành viên nào.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            
            <!-- THANH PHÂN TRANG -->
            <?php if($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <!-- Nút Trang Đầu -->
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . '1'; ?>">Đầu</a>
                    </li>
                    <!-- Nút Trước -->
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page-1); ?>">Trước</a>
                    </li>

                    <!-- Các số trang (Hiển thị tối đa 5 trang xung quanh trang hiện tại) -->
                    <?php 
                    $start_p = max(1, $page - 2);
                    $end_p = min($total_pages, $page + 2);
                    for($i = $start_p; $i <= $end_p; $i++): 
                    ?>
                        <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                            <a class="page-link" href="<?php echo $base_url . $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Nút Sau -->
                    <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link" href="<?php echo $base_url . ($page+1); ?>">Sau</a>
                    </li>
                    <!-- Nút Cuối -->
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