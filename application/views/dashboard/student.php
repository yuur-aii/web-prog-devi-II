<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Öğrenci Paneli</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    Merhaba, <?php echo $this->session->userdata('name'); ?>
                </span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-outline-danger btn-sm">Çıkış Yap</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Yeni İzin Talebi</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo site_url('dashboard/request_leave'); ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">İzin Tarihi</label>
                                <input type="date" name="leave_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nedeniniz</label>
                                <textarea name="reason" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Talebi Gönder</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Geçmiş İzinlerim</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tarih</th>
                                    <th>Neden</th>
                                    <th>Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if(!empty($leaves)): ?>
                                <?php foreach($leaves as $leave): ?>
                                    <tr>
                                        <td><?= $leave['leave_date'] ?></td>
                                        <td><?= $leave['reason'] ?></td>
                                        <td>
                                            <?php 
                                            $badgeClass = 'bg-secondary';
                                            if($leave['status'] == 'onaylandi') $badgeClass = 'bg-success';
                                            elseif($leave['status'] == 'reddedildi') $badgeClass = 'bg-danger';
                                            elseif($leave['status'] == 'bekliyor') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= ucfirst($leave['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center py-3">Kayıt yok.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>