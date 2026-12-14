<?php
// Bookstore: co DB_HOST thi doc MySQL, khong co thi dung du lieu mau (hosting)
$books = array(
    array('ten' => 'Lap trinh PHP co ban', 'tacgia' => 'Nguyen Van A', 'gia' => 120000),
    array('ten' => 'Docker cho nguoi moi', 'tacgia' => 'Tran Thi B', 'gia' => 150000),
    array('ten' => 'Git va GitHub', 'tacgia' => 'Le Van C', 'gia' => 99000),
);
$nguon = 'Du lieu mau (khong dung DB)';
$loi = '';

if (getenv('DB_HOST')) {
    $conn = @new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASS'), getenv('DB_NAME'));
    if ($conn->connect_error) {
        $loi = $conn->connect_error;
    } else {
        $conn->set_charset('utf8');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ten'])) {
            $st = $conn->prepare('INSERT INTO books (ten, tacgia, gia) VALUES (?, ?, ?)');
            $gia = (int) $_POST['gia'];
            $st->bind_param('ssi', $_POST['ten'], $_POST['tacgia'], $gia);
            $st->execute();
            header('Location: ./');
            exit;
        }
        $books = array();
        $rs = $conn->query('SELECT * FROM books ORDER BY id');
        while ($r = $rs->fetch_assoc()) { $books[] = $r; }
        $nguon = 'MySQL ' . $conn->server_info;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Bookstore</title></head>
<body style="font-family:sans-serif;max-width:750px;margin:30px auto">
  <h1>Bookstore</h1>
  <p>Phien ban: <b>v1.0</b> | PHP <?php echo phpversion(); ?> | Nguon: <?php echo $nguon; ?></p>
  <?php if ($loi): ?><p style="color:red">Loi ket noi MySQL: <?php echo htmlspecialchars($loi); ?> (doi 30 giay roi F5)</p><?php endif; ?>
  <?php if (getenv('DB_HOST') && !$loi): ?>
  <form method="post" action="">
    <input name="ten" placeholder="Ten sach" required>
    <input name="tacgia" placeholder="Tac gia">
    <input name="gia" type="number" placeholder="Gia">
    <button type="submit">Them sach</button>
  </form>
  <?php endif; ?>
  <table border="1" cellpadding="6" style="border-collapse:collapse;margin-top:15px">
    <tr><th>Ten sach</th><th>Tac gia</th><th>Gia</th></tr>
    <?php foreach ($books as $b): ?>
    <tr><td><?php echo htmlspecialchars($b['ten']); ?></td><td><?php echo htmlspecialchars($b['tacgia']); ?></td><td><?php echo number_format($b['gia']); ?></td></tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
