<?php require '../config.php';
require '../functions/catalog.php';
require '../functions/media.php';
require '../functions/attributes.php';
require 'functions/logs.php';
require 'functions/account.php';
if (empty($_SESSION['admin']) || !($admin = q('SELECT * FROM admins WHERE id=?', [$_SESSION['admin']])->fetch())) go('login.php');
$uname = $admin['username'];
$tok = abh_csrf();
$t = $_GET['t'] ?? 'dashboard';
$id = (int)($_GET['id'] ?? 0);
$msg = '';
$error = '';
$tax = ['root_categories' => 'Root Categories', 'product_sub_cate' => 'Sub Categories', 'brands' => 'Brands'];
$modules = ['root_categories', 'product_sub_cate', 'brands', 'sku', 'pricing', 'stock', 'images', 'videos', 'documents', 'seo', 'attributes', 'checkout'];
function enabled($m)
{
    return setting('module_' . $m, 'on') === 'on';
}
function field($n, $label, $v = '', $type = 'text')
{
    echo '<label>' . e($label) . '<input type="' . e($type) . '" name="' . e($n) . '" value="' . e($v) . '"' . ($n === 'name' ? ' required' : '') . '></label>';
}
function choose($n, $label, $rows, $v = null)
{
    echo '<label>' . e($label) . '<select name="' . e($n) . '"><option value="">None</option>';
    foreach ($rows as $r) echo '<option value="' . e($r['id']) . '" ' . ((string)$v === (string)$r['id'] ? 'selected' : '') . '>' . e($r['name']) . '</option>';
    echo '</select></label>';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        post();
        $a = $_POST['action'] ?? '';
        if ($t === 'account') {
            $r = admin_account_update($abhPdo, (int)$_SESSION['admin'], $_POST);
            $msg = $r['msg'];
        } elseif ($a === 'save_product') {
            $new = [];
            $old = [];
            $abhPdo->beginTransaction();
            try {
                if ($id) {
                    $existing = product_get($id);
                    if (!$existing) throw new RuntimeException('Not found');
                    $d = array_replace($existing, $_POST);
                    product_update($id, $d);
                } else {
                    $d = $_POST;
                    $id = product_add($d);
                }
                media_save($id, $d, $new, $old);
                if (enabled('seo')) seo_save($id, $d);
                if (enabled('attributes')) attribute_values_save($id, $d);
                $abhPdo->commit();
                media_cleanup($old);
            } catch (Throwable $x) {
                $abhPdo->rollBack();
                media_cleanup($new);
                throw $x;
            }
            $msg = 'Product saved';
        } elseif ($a === 'archive') {
            product_delete((int)$_POST['id']);
            $msg = 'Archived';
        } elseif (isset($tax[$t]) && $a === 'save') {
            taxonomy_save($t, $_POST, $id);
            $msg = 'Saved';
        } elseif (isset($tax[$t]) && $a === 'delete') {
            q("DELETE FROM $t WHERE id=?", [(int)$_POST['id']]);
            $msg = 'Deleted';
        } elseif ($t === 'attributes' && $a === 'save') {
            attributes_save($id, $_POST);
            $msg = 'Saved';
        } elseif ($t === 'attributes' && $a === 'delete') {
            q('DELETE FROM attributes WHERE id=?', [(int)$_POST['id']]);
            $msg = 'Deleted';
        } elseif ($t === 'settings') {
            foreach (['store_name', 'contact_email', 'currency'] as $k) q('INSERT INTO settings VALUES(?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)', [$k, $_POST[$k] ?? '']);
            foreach ($modules as $m) q('INSERT INTO settings VALUES(?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)', ['module_' . $m, isset($_POST['module'][$m]) ? 'on' : 'off']);
            $msg = 'Settings saved';
        } elseif ($t === 'security' && $a === 'unblock') {
            q('DELETE FROM auth_ip_limits WHERE ip=?', [$_POST['ip']]);
            $msg = 'Unblocked';
        } elseif ($t === 'orders' && $a === 'order_status') {
            if (!in_array($_POST['status'], ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'])) throw new RuntimeException('Invalid status');
            q('UPDATE orders SET status=? WHERE id=?', [$_POST['status'], (int)$_POST['id']]);
            $msg = 'Updated (stock not restored automatically)';
        } else throw new RuntimeException('Unknown action');
        if ($t !== 'account') q('INSERT INTO terminal_log(event,admin_id,detail,ip_hash,ip) VALUES(?,?,?,?,?)', ['catalog_action', $_SESSION['admin'], substr($t . ':' . $a, 0, 255), hash('sha256', $_SERVER['REMOTE_ADDR'] ?? ''), $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (Throwable $x) {
        error_log($x->getMessage());
        $error = 'Operation failed. Check values and server log.';
    }
}
?>
<!doctype html>
<html>

<head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <script>
        document.documentElement.dataset.theme = localStorage.getItem('shopTheme') || 'day'
    </script>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/theme.js" defer></script>
</head>

<body>
    <header><strong><?= e(setting('store_name', 'Universal Commerce')) ?></strong>
        <div><button onclick="shopTheme()">☀ / ☾</button><a href="../">Store</a> · <a href="logout.php">Logout</a></div>
    </header>
    <div class="shell">
        <nav><?php foreach (['dashboard' => 'Dashboard', ...$tax, 'products' => 'All Products', 'edit' => 'Add Product', 'attributes' => 'Attributes', 'orders' => 'Orders', 'settings' => 'Settings', 'security' => 'Security', 'logs' => 'Activity Logs', 'account' => 'Account Settings'] as $k => $v): if ((isset($tax[$k]) || $k === 'attributes') && !enabled($k)) continue; ?><a href="?t=<?= e($k) ?>"><?= e($v) ?></a><?php endforeach; ?></nav>
        <main>
            <p class="ok"><?= e($msg) ?></p>
            <p class="error"><?= e($error) ?></p>
            <?php if ($t === 'dashboard'): ?><h1>Dashboard</h1>
                <div class="grid"><?php foreach (['products' => 'Products', 'orders' => 'Orders', 'root_categories' => 'Categories', 'brands' => 'Brands'] as $k => $v): ?><section>
                            <p><?= e($v) ?></p>
                            <h2><?= q("SELECT COUNT(*) FROM $k")->fetchColumn() ?></h2>
                        </section><?php endforeach; ?></div>
            <?php elseif ($t === 'products'): ?><h1>Products</h1><a class="btn" href="?t=edit">Add Product</a>
                <form><input type="hidden" name="t" value="products"><input name="q" placeholder="Search" value="<?= e($_GET['q'] ?? '') ?>"><button>Search</button></form>
                <section class="scroll">
                    <table>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr><?php foreach (product_get_all($_GET['q'] ?? '') as $r): ?><tr>
                                <td><?php if ($im = main_image($r['id'])): ?><img class="thumb" src="../<?= e($im) ?>"><?php endif; ?></td>
                                <td><?= e($r['name']) ?></td>
                                <td><?= e(product_price($r)) ?></td>
                                <td><?= e($r['stock'] ?? 'Unlimited') ?></td>
                                <td><?= e($r['status']) ?></td>
                                <td><a href="?t=edit&id=<?= $r['id'] ?>">Edit</a>
                                    <form method="post" onsubmit="return confirm('Archive product?')"><?php csrf(); ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="action" value="archive">Archive</button></form>
                                </td>
                            </tr><?php endforeach; ?>
                    </table>
                </section>
            <?php elseif ($t === 'edit'): $r = $id ? product_get($id) : [];
                if (!$r && $id) exit('Not found'); ?><h1><?= $id ? 'Update' : 'Add' ?> Product</h1>
                <form method="post" enctype="multipart/form-data" action="?t=edit&id=<?= $id ?>"><?php csrf(); ?><section>
                        <h2>Basic information</h2>
                        <div class="grid"><?php field('name', 'Product name *', $r['name'] ?? ''); ?><label>Slug (automatic)<input readonly id="slug" value="<?= e($r['slug'] ?? '') ?>"></label><?php foreach (['root_categories' => 'root_id', 'product_sub_cate' => 'sub_id', 'brands' => 'brand_id'] as $table => $key) if (enabled($table)) choose($key, $tax[$table], q("SELECT id,name FROM $table ORDER BY name")->fetchAll(), $r[$key] ?? null);
                                                                                                                                                                                        if (enabled('sku')) field('sku', 'SKU', $r['sku'] ?? ''); ?><label>Status<select name="status"><?php foreach (['Draft', 'Active', 'Inactive', 'Archived'] as $s): ?><option <?= ($r['status'] ?? 'Draft') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label></div><?php foreach (['description' => 'Description', 'other_info' => 'Other information'] as $k => $v): ?><label><?= $v ?><textarea name="<?= $k ?>"><?= e($r[$k] ?? '') ?></textarea></label><?php endforeach; ?>
                    </section>
                    <section>
                        <h2>Pricing and stock</h2>
                        <div class="grid"><?php if (enabled('pricing')) {
                                                field('original_price', 'Original price', $r['original_price'] ?? '');
                                                field('sale_price', 'Sale price', $r['sale_price'] ?? ''); ?><label>Discount visibility<select name="discount_visibility">
                                        <option>Show</option>
                                        <option <?= ($r['discount_visibility'] ?? '') === 'Hide' ? 'selected' : '' ?>>Hide</option>
                                    </select></label><?php }
                                                    if (enabled('stock')) field('stock', 'Stock (blank = unlimited)', $r['stock'] ?? '', 'number'); ?></div>
                    </section>
                    <?php if (enabled('attributes')): ?><section>
                            <h2>Custom attributes</h2><?php foreach (q('SELECT * FROM attributes WHERE active=1')->fetchAll() as $a): $v = $id ? q('SELECT value FROM product_attribute_values WHERE product_id=? AND attribute_id=?', [$id, $a['id']])->fetchColumn() : ''; ?><div data-root="<?= e($a['root_id'] ?? '') ?>"><label><?= e($a['name']) ?><?= $a['required_flag'] ? ' *' : '' ?><?php if ($a['field_type'] === 'dropdown' || $a['field_type'] === 'boolean'): ?><select name="attr[<?= $a['id'] ?>]">
                                            <option value="">None</option><?php foreach ($a['field_type'] === 'boolean' ? ['Yes', 'No'] : array_map('trim', explode(',', $a['options'])) as $o): ?><option <?= ($v === $o ? 'selected' : '') ?>><?= e($o) ?></option><?php endforeach; ?>
                                        </select><?php elseif ($a['field_type'] === 'textarea'): ?><textarea name="attr[<?= $a['id'] ?>]"><?= e($v) ?></textarea><?php else: ?><input type="<?= e($a['field_type']) ?>" name="attr[<?= $a['id'] ?>]" value="<?= e($v) ?>"><?php endif; ?></label></div><?php endforeach; ?>
                        </section><?php endif; ?>
                    <?php if (enabled('images')): ?><section>
                            <h2>Images (main + 10 gallery)</h2>
                            <div class="grid"><?php for ($i = 0; $i <= 10; $i++): $im = q('SELECT * FROM products_images WHERE product_id=? AND slot=?', [$id, $i])->fetch(); ?><div><label><?= $i ? 'Gallery ' . $i : 'Main image' ?><input type="file" name="image<?= $i ?>" accept="image/jpeg,image/png,image/webp"></label><?php if ($im): ?><img class="thumb" src="../<?= e($im['path']) ?>"><label><input type="checkbox" name="remove<?= $i ?>"> Remove</label><?php endif;
                                                                                                                                                                                                                                                                                                                                                                                                                                        field('alt' . $i, 'ALT text', $im['alt'] ?? ''); ?></div><?php endfor; ?></div>
                        </section><?php endif; ?>
                    <?php foreach (['video' => 'products_videos', 'document' => 'products_documents'] as $kind => $table): if (!enabled($kind === 'video' ? 'videos' : 'documents')) continue;
                        $path = q("SELECT path FROM $table WHERE product_id=?", [$id])->fetchColumn(); ?><section><label><?= e(ucfirst($kind)) ?><input type="file" name="<?= $kind ?>"></label><?php if ($path): ?><a href="../<?= e($path) ?>">Current file</a><label><input type="checkbox" name="remove_<?= $kind ?>">Remove</label><?php endif; ?></section><?php endforeach; ?>
                    <?php if (enabled('seo')): $seo = q('SELECT * FROM products_seo WHERE product_id=?', [$id])->fetch() ?: []; ?><section>
                            <h2>SEO</h2><?php foreach (['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'og_title', 'og_description', 'og_image'] as $k) field($k, ucwords(str_replace('_', ' ', $k)), $seo[$k] ?? ''); ?>
                        </section><?php endif; ?><button name="action" value="save_product">Save product</button>
                </form>
                <script>
                    let n = document.querySelector('[name=name]');
                    if (n && !<?= json_encode((bool)$id) ?>) n.oninput = () => document.querySelector('#slug').value = n.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                    let root = document.querySelector('[name=root_id]');

                    function attrs() {
                        document.querySelectorAll('[data-root]').forEach(x => x.hidden = !!x.dataset.root && x.dataset.root !== root?.value)
                    }
                    root?.addEventListener('change', attrs);
                    attrs()
                </script>
            <?php elseif (isset($tax[$t]) || $t === 'attributes'): $r = $id ? q("SELECT * FROM $t WHERE id=?", [$id])->fetch() : []; ?><h1><?= e($tax[$t] ?? 'Attributes') ?></h1>
                <section>
                    <form method="post"><?php csrf();
                                        field('name', 'Name *', $r['name'] ?? '');
                                        if ($t === 'product_sub_cate' || $t === 'attributes') choose('root_id', 'Root category', q('SELECT id,name FROM root_categories')->fetchAll(), $r['root_id'] ?? null);
                                        if ($t === 'attributes'): ?><label>Type<select name="field_type"><?php foreach (['text', 'number', 'dropdown', 'textarea', 'date', 'boolean'] as $s): ?><option <?= ($r['field_type'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label><?php field('options', 'Comma separated options', $r['options'] ?? ''); ?><label><input type="checkbox" name="required_flag" <?= !empty($r['required_flag']) ? 'checked' : '' ?>>Required</label><label><input type="checkbox" name="active" <?= ($r['active'] ?? 1) ? 'checked' : '' ?>>Active</label><?php else: ?><label>Status<select name="status">
                                    <option>Active</option>
                                    <option <?= ($r['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select></label><?php endif; ?><button name="action" value="save">Save</button></form>
                </section>
                <section><?php foreach (q("SELECT * FROM $t ORDER BY id DESC")->fetchAll() as $r): ?><form method="post" onsubmit="return confirm('Delete?')"><?php csrf(); ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><?= e($r['name']) ?> · <a href="?t=<?= $t ?>&id=<?= $r['id'] ?>">Edit</a><button name="action" value="delete">Delete</button></form><?php endforeach; ?></section>
            <?php elseif ($t === 'settings'): ?><h1>Settings</h1>
                <section>
                    <form method="post"><?php csrf();
                                        foreach (['store_name', 'contact_email', 'currency'] as $k) field($k, $k, setting($k, $k === 'currency' ? 'INR' : ''));
                                        foreach ($modules as $m): ?><label><input type="checkbox" name="module[<?= $m ?>]" <?= enabled($m) ? 'checked' : '' ?>><?= e($m) ?></label><?php endforeach; ?><button>Save</button></form>
                </section>
            <?php elseif ($t === 'account'): require 'views/account.php';
            elseif ($t === 'security'): ?><h1>IP Security</h1><?php foreach (q('SELECT * FROM auth_ip_limits')->fetchAll() as $r): ?><section>
                        <form method="post"><?php csrf(); ?><input type="hidden" name="ip" value="<?= e($r['ip']) ?>"><?= e($r['ip']) ?> · <?= e($r['failed_attempts']) ?> · <?= e($r['blocked_until']) ?><button name="action" value="unblock">Unblock</button></form>
                    </section><?php endforeach; ?>
            <?php elseif ($t === 'logs'): ?><h1>Activity logs</h1>
                <section class="scroll">
                    <table><?php foreach (q('SELECT * FROM terminal_log ORDER BY id DESC LIMIT 200')->fetchAll() as $r): ?><tr>
                                <td><?= e($r['created_at']) ?></td>
                                <td><?= e($r['event']) ?></td>
                                <td><?= e($r['detail']) ?></td>
                                <td><?= e($r['ip']) ?></td>
                            </tr><?php endforeach; ?></table>
                </section>
            <?php elseif ($t === 'orders'): ?><h1>Orders</h1><?php foreach (q('SELECT * FROM orders ORDER BY id DESC')->fetchAll() as $r): ?><section>
                        <h3>#<?= $r['id'] ?> <?= e($r['customer_name']) ?> — <?= e($r['total']) ?></h3>
                        <p><?= e($r['email']) ?> · <?= e($r['address']) ?></p><?php foreach (q('SELECT * FROM order_items WHERE order_id=?', [$r['id']])->fetchAll() as $i): ?><p><?= e($i['name']) ?> × <?= $i['quantity'] ?> — <?= e($i['price']) ?></p><?php endforeach; ?><form method="post"><?php csrf(); ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status"><?php foreach (['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select><button name="action" value="order_status">Update</button></form>
                    </section><?php endforeach;
                                                        endif; ?>
        </main>
    </div>
    <script>
        document.querySelectorAll('[data-eye]').forEach(b => b.onclick = () => {
            let i = b.previousElementSibling;
            i.type = i.type === 'password' ? 'text' : 'password';
            b.textContent = i.type === 'password' ? 'Show' : 'Hide'
        })
    </script>
</body>

</html>