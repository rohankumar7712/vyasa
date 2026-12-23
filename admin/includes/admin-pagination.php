<?php
// ========================================================
// REUSABLE SERVER-SIDE PAGINATION HELPER & RENDERER
// ========================================================

/**
 * Expand repeated named placeholders (e.g. `:q` used 3 times) into unique
 * placeholders (`:q__0`, `:q__1`, `:q__2`) so native PDO prepared statements
 * (`ATTR_EMULATE_PREPARES => false`) never throw SQLSTATE[HY093].
 */
function admin_expand_repeated_named_params(string $sql, array $params): array
{
    if (empty($params)) {
        return [$sql, $params];
    }

    $expandedParams = [];
    $counters = [];

    $expandedSql = preg_replace_callback('/:([a-zA-Z_][a-zA-Z0-9_]*)/', function ($m) use ($params, &$expandedParams, &$counters) {
        $key = ':' . $m[1];
        if (!array_key_exists($key, $params)) {
            return $m[0];
        }
        $idx = $counters[$key] ?? 0;
        $counters[$key] = $idx + 1;
        $uniqueKey = $idx === 0 ? $key : ($key . '__dup' . $idx);
        $expandedParams[$uniqueKey] = $params[$key];
        return $uniqueKey;
    }, $sql);

    return [$expandedSql, $expandedParams];
}

/**
 * Compute pagination offsets and execute COUNT + LIMIT/OFFSET query cleanly.
 */
function admin_paginate_sql(
    PDO $pdo,
    string $selectSql,
    string $fromWhereSql,
    string $orderBySql,
    array $params = [],
    int $perPage = 15
): array {
    $page = max(1, (int)($_GET['page'] ?? 1));
    [$boundFromWhere, $boundParams] = admin_expand_repeated_named_params($fromWhereSql, $params);

    $countStmt = $pdo->prepare("SELECT COUNT(*) $boundFromWhere");
    foreach ($boundParams as $k => $v) {
        $countStmt->bindValue($k, $v);
    }
    $countStmt->execute();
    $totalFiltered = (int)$countStmt->fetchColumn();

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $dataSql = "$selectSql $boundFromWhere ORDER BY $orderBySql LIMIT :_pag_limit OFFSET :_pag_offset";
    $dataStmt = $pdo->prepare($dataSql);
    foreach ($boundParams as $k => $v) {
        $dataStmt->bindValue($k, $v);
    }
    $dataStmt->bindValue(':_pag_limit', $perPage, PDO::PARAM_INT);
    $dataStmt->bindValue(':_pag_offset', $offset, PDO::PARAM_INT);
    $dataStmt->execute();

    return [
        'rows'           => $dataStmt->fetchAll(PDO::FETCH_ASSOC),
        'page'           => $page,
        'per_page'       => $perPage,
        'offset'         => $offset,
        'total_filtered' => $totalFiltered,
        'total_pages'    => $totalPages,
    ];
}

/**
 * Build URL preserving current GET query parameters with target page override.
 */
function admin_pagination_url(int $targetPage): string {
    $query = $_GET;
    $query['page'] = $targetPage;
    foreach ($query as $k => $v) {
        if ($v === '' || $v === null) {
            unset($query[$k]);
        }
    }
    return '?' . http_build_query($query);
}

/**
 * Render consistent pagination footer across admin list views.
 */
function render_admin_pagination(array $pag, int $totalUnfiltered, string $nounPlural = 'records'): void {
    $rowCount      = count($pag['rows']);
    $totalFiltered = (int)$pag['total_filtered'];
    $page          = (int)$pag['page'];
    $totalPages    = (int)$pag['total_pages'];
    $offset        = (int)$pag['offset'];
    $startNum      = $totalFiltered > 0 ? $offset + 1 : 0;
    $endNum        = $totalFiltered > 0 ? $offset + $rowCount : 0;
    ?>
    <div class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div class="footer-pagination-info" style="font-size: 0.85rem; color: #64748b;">
            <?php if ($totalFiltered > 0): ?>
                Showing <strong><?php echo $startNum; ?>–<?php echo $endNum; ?></strong> of <strong><?php echo $totalFiltered; ?></strong> <?php echo e($nounPlural); ?>
            <?php else: ?>
                Showing <strong>0</strong> of <strong>0</strong> <?php echo e($nounPlural); ?>
            <?php endif; ?>
            <?php if ($totalFiltered < $totalUnfiltered): ?>
                (filtered from <?php echo $totalUnfiltered; ?> total)
            <?php endif; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="pagination-controls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                <?php if ($page > 1): ?>
                    <a href="<?php echo e(admin_pagination_url($page - 1)); ?>"
                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                        <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                    </a>
                <?php else: ?>
                    <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                        <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                    </span>
                <?php endif; ?>

                <?php
                    $startPage = max(1, $page - 2);
                    $endPage   = min($totalPages, $page + 2);
                    for ($p = $startPage; $p <= $endPage; $p++):
                ?>
                    <?php if ($p === $page): ?>
                        <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                            <?php echo $p; ?>
                        </span>
                    <?php else: ?>
                        <a href="<?php echo e(admin_pagination_url($p)); ?>"
                           style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                            <?php echo $p; ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?php echo e(admin_pagination_url($page + 1)); ?>"
                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                        Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                    </a>
                <?php else: ?>
                    <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                        Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

