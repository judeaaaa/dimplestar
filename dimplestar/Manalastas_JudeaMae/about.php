
<?php
include_once 'php_includes/connection.php';

$about_text = "Year 2004 of May changes has been made, Napat Transit became Dimple Star Transport.";
$edited_by = '';
$edited_email = '';
$edited_at = '';

$result = mysqli_query($conn, "SELECT * FROM about_audit ORDER BY edited_at DESC LIMIT 1");
if ($row = mysqli_fetch_assoc($result)) {
    $about_text = $row['about_text'];
    $edited_by = $row['edited_by'];
    $edited_email = $row['edited_email'];
    $edited_at = $row['edited_at'];
}

$is_admin = false;
if (isset($_SESSION['email'])) {
    $user_email = $_SESSION['email'];
    $stmt = mysqli_prepare($conn, "SELECT fname, lname, role FROM members WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $user_email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $fname, $lname, $role);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    $user_name = trim($fname . ' ' . $lname);
    if ($role === 'a') {
        $is_admin = true;
    }
}

if ($is_admin && isset($_POST['about_text'])) {
    $new_about = $_POST['about_text'];
    $stmt = mysqli_prepare($conn, "INSERT INTO about_audit (about_text, edited_by, edited_email, edited_at) VALUES (?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "sss", $new_about, $user_name, $user_email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: about.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Dimple Star Transport</title>
    <link rel="stylesheet" type="text/css" href="style/style.css" />
    <link rel="icon" href="images/icon.ico" type="image/x-con">
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="main-container">
        <div class="content-section">
            <h1 class="content-title">ABOUT US</h1>
            
            <div class="historical-image-container">
                <img src="images/oldbus.jpg" alt="Historical Bus" class="historical-image">
                <div class="image-caption">
                    Photo taken on October 16, 1993. Napat Transit (now Dimple Star Transport) NVR-963<br>
                    (fleet No 800) going to Alabang and jeepneys under the Light Rail Line in Taft Ave near<br>
                    United Nations Avenue, Ermita, Manila, Philippines.
                </div>
            </div>


            <div class="highlight-box">
                <?php if ($is_admin): ?>
                    <form method="post" action="about.php">
                        <textarea name="about_text" class="highlight-text" style="width:100%;min-height:60px;"><?php echo htmlspecialchars($about_text); ?></textarea>
                        <button type="submit" class="submit-button">Save</button>
                    </form>
                    <div class="highlight-preview" style="margin-top:10px;">
                        <b>Preview:</b>
                        <div class="highlight-text" style="background:#f9f9f9;padding:4px 8px;border-radius:4px;white-space:pre-wrap;line-height:1;"><?php echo nl2br(htmlspecialchars($about_text)); ?></div>
                    </div>
                    <div class="audit-trail" style="font-size:0.9em;color:#555;margin-top:8px;">
                        <?php if ($edited_by && $edited_at): ?>
                            Last edited by <b><?php echo htmlspecialchars($edited_by); ?></b> (<?php echo htmlspecialchars($edited_email); ?>) on <b><?php echo htmlspecialchars($edited_at); ?></b>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="highlight-text" style="white-space:pre-wrap;line-height:1;"><?php echo nl2br(htmlspecialchars($about_text)); ?></p>
                <?php endif; ?>
            </div>

            <!-- Last 10 edits table -->
            <?php if ($is_admin): ?>
            <div style="margin: 30px 0;">
                <h3>Last Edits</h3>
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f0f0f0;">
                            <th style="border:1px solid #ccc;padding:6px;">Edited By</th>
                            <th style="border:1px solid #ccc;padding:6px;">Email</th>
                            <th style="border:1px solid #ccc;padding:6px;">Date/Time</th>
                            <th style="border:1px solid #ccc;padding:6px;">Text Edited</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $edits_result = mysqli_query($conn, "SELECT * FROM about_audit ORDER BY edited_at DESC LIMIT 10");
                        while ($edit = mysqli_fetch_assoc($edits_result)) {
                            echo '<tr>';
                            echo '<td style=\'border:1px solid #ccc;padding:6px;\'>' . htmlspecialchars($edit['edited_by']) . '</td>';
                            echo '<td style=\'border:1px solid #ccc;padding:6px;\'>' . htmlspecialchars($edit['edited_email']) . '</td>';
                            echo '<td style=\'border:1px solid #ccc;padding:6px;\'>' . htmlspecialchars($edit['edited_at']) . '</td>';
                            echo '<td style=\'border:1px solid #ccc;padding:6px;white-space:pre-wrap;max-width:350px;overflow-x:auto;\'>' . htmlspecialchars($edit['about_text']) . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="features-grid about-features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><img src="images/icon/target.png"></div>
                    <h3 class="feature-title">Mission</h3>
                    <p class="feature-description">To provide superior transport service to Metro Manila and Mindoro Province commuters.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><img src="images/icon/eye.png"></div>
                    <h3 class="feature-title">Vision</h3>
                    <p class="feature-description">To lead the bus transport industry through its innovation service to the riding public.</p>
                </div>
            </div>
        </div>
    </div>
</body>
<footer class="footer">
    <div class="copyright">© Dimple Star Transport</div>
</footer>
</html>