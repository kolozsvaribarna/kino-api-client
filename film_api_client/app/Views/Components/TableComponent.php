<?php

namespace App\Views\Components;

class TableComponent
{
    /**
     * Render a data table.
     * @param array $headers Column headers
     * @param array $rows    Array of row arrays
     */
    public static function render(array $headers, array $rows): void
    {
        ?>
        <div class="data-table-wrap animate-in">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach ($headers as $h): ?>
                            <th>
                                <?= htmlspecialchars($h) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="<?= count($headers) ?>" style="text-align:center;color:var(--text-muted);padding:40px;">No
                                data found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <?php foreach ($row as $cell): ?>
                                    <td>
                                        <?= $cell ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
