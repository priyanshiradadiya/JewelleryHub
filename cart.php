// ----------------- PLACE ORDER (SAFE VERSION) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $jid = isset($_POST['jid']) ? (int)$_POST['jid'] : $jid;

    if (!empty($_SESSION['jcart'])) {
        $ids = implode(',', array_map('intval', array_keys($_SESSION['jcart'])));
        $sql = "SELECT design_id, price, jeweller_id FROM jeweller_designs WHERE design_id IN ($ids)";
        $res = mysqli_query($conn, $sql);

        $cart_rows   = [];
        $grand_total = 0;
        $total_qty   = 0;
        $order_jid   = $jid; // Use URL jid as fallback

        while ($row = mysqli_fetch_assoc($res)) {
            $id   = (int)$row['design_id'];
            $qty  = (int)$_SESSION['jcart'][$id];
            $price = (int)$row['price'];
            $item_total = $qty * $price;

            $grand_total += $item_total;
            $total_qty   += $qty;

            $cart_rows[] = [
                'design_id' => $id,
                'jeweller_id' => isset($row['jeweller_id']) ? (int)$row['jeweller_id'] : $jid,
                'qty'       => $qty,
                'price'     => $price
            ];
        }

        if (!empty($cart_rows)) {
            $first      = $cart_rows[0];
            $first_design = $first['design_id'];

            $address = mysqli_real_escape_string($conn, 'Customer address here');
            $status  = 'pending';
            $customer_id = isset($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 1;

            // TRY orders table WITH jeweller_id first
            $sql_order = "INSERT INTO orders
                          (customer_id, jeweller_id, design_id, quantity, total_price, address, order_date, status)
                          VALUES
                          ($customer_id, $order_jid, $first_design, $total_qty, $grand_total, '$address', NOW(), '$status')";
            
            if (mysqli_query($conn, $sql_order)) {
                $order_id = mysqli_insert_id($conn);
            } else {
                // FALLBACK: orders table WITHOUT jeweller_id
                $sql_order = "INSERT INTO orders
                              (customer_id, design_id, quantity, total_price, address, order_date, status)
                              VALUES
                              ($customer_id, $first_design, $total_qty, $grand_total, '$address', NOW(), '$status')";
                mysqli_query($conn, $sql_order);
                $order_id = mysqli_insert_id($conn);
            }

            // Insert order_items (try with jeweller_id first)
            foreach ($cart_rows as $it) {
                $d_id  = $it['design_id'];
                $j_id  = $it['jeweller_id'];
                $qty   = $it['qty'];
                $price = $it['price'];

                $sql_item = "INSERT INTO order_items
                             (order_id, design_id, jeweller_id, quantity, price)
                             VALUES
                             ($order_id, $d_id, $j_id, $qty, $price)";
                
                if (!mysqli_query($conn, $sql_item)) {
                    // FALLBACK without jeweller_id
                    $sql_item = "INSERT INTO order_items
                                 (order_id, design_id, quantity, price)
                                 VALUES
                                 ($order_id, $d_id, $qty, $price)";
                    mysqli_query($conn, $sql_item);
                }
            }

            $_SESSION['jcart']       = [];
            $_SESSION['jcart_total'] = $grand_total;
            header("Location: order_success.php?jid=".$order_jid."&amount=".$grand_total);
            exit;
        }
    }
    header("Location: jcart.php?jid=".$jid);
    exit;
}
