<?php $this->load->view('layout/header', compact('title', 'username', 'profile_photo', 'level')); ?>
<div class="content">
    <h2>Selamat datang, <?= htmlspecialchars($username) ?>!</h2>
    <p>Level/Jabatan: <b><?= htmlspecialchars($level) ?></b></p>

    <div style="margin: 30px 0;">
        <h3>Ringkasan Equipment</h3>
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php
            $equipment_stats = [];
            if (!empty($equipment_summary)) {
                foreach ($equipment_summary as $summary) {
                    $equipment_stats[$summary->equipment_type][$summary->status] = $summary->total;
                }
            }

            $equipment_types = [
                'APAR' => ['name' => 'APAR', 'color' => '#dc3545'],
                'HYDRANT' => ['name' => 'Hydrant', 'color' => '#007bff'],
                'TANDU' => ['name' => 'Tandu', 'color' => '#28a745'],
                'SCBA' => ['name' => 'SCBA', 'color' => '#ffc107'],
                'SLING' => ['name' => 'Sling', 'color' => '#6f42c1']
            ];

            foreach ($equipment_types as $code => $info):
                $active = $equipment_stats[$code]['Active'] ?? 0;
                $inactive = $equipment_stats[$code]['Inactive'] ?? 0;
                $maintenance = $equipment_stats[$code]['Maintenance'] ?? 0;
                $total = $active + $inactive + $maintenance;
                ?>
                <div
                    style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid <?= $info['color'] ?>;">
                    <h4 style="margin: 0 0 15px 0; color: <?= $info['color'] ?>;"><?= $info['name'] ?></h4>
                    <div style="font-size: 24px; font-weight: bold; margin-bottom: 10px;"><?= $total ?> Unit</div>
                    <div style="font-size: 14px; color: #666;">
                        <div style="margin: 5px 0;">
                            <span style="color: #28a745;">●</span> Active: <?= $active ?>
                        </div>
                        <div style="margin: 5px 0;">
                            <span style="color: #dc3545;">●</span> Inactive: <?= $inactive ?>
                        </div>
                        <div style="margin: 5px 0;">
                            <span style="color: #ffc107;">●</span> Maintenance: <?= $maintenance ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin: 30px 0;">
        <h3>Inspection Trends - Last 12 Months</h3>
        <p style="color: #666; margin-bottom: 20px;">Monthly inspection counts for each equipment type. Red line
            indicates minimum required inspections per month.</p>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php
            $equipment_types = [
                'APAR' => ['name' => 'APAR', 'color' => 'rgba(220, 53, 69, 0.8)'],
                'HYDRANT' => ['name' => 'Hydrant', 'color' => 'rgba(0, 123, 255, 0.8)'],
                'TANDU' => ['name' => 'Tandu', 'color' => 'rgba(40, 167, 69, 0.8)'],
                'SCBA' => ['name' => 'SCBA', 'color' => 'rgba(255, 193, 7, 0.8)'],
                'SLING' => ['name' => 'Sling', 'color' => 'rgba(111, 66, 193, 0.8)']
            ];

            foreach ($equipment_types as $code => $info):
                // Get the data for this equipment type
                $chart_data = isset($monthly_inspection_data[$code]) ? $monthly_inspection_data[$code] : [];

                // Get equipment count for minimum check calculation
                $equipment_count = 0;
                if (!empty($equipment_summary)) {
                    foreach ($equipment_summary as $summary) {
                        if ($summary->equipment_type === $code) {
                            $equipment_count += $summary->total;
                        }
                    }
                }
                $min_checks_per_month = $equipment_count; // Assuming monthly inspection required
                ?>
                <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <h4 style="margin: 0 0 15px 0; color: <?= str_replace('0.8', '1', $info['color']) ?>;">
                        <?= $info['name'] ?> Inspections
                    </h4>
                    <div style="position: relative; height: 300px;">
                        <canvas id="chart<?= $code ?>" width="400" height="300"></canvas>
                    </div>
                    <div style="margin-top: 10px; font-size: 12px; color: #666;">
                        <span style="color: <?= str_replace('0.8', '1', $info['color']) ?>;">●</span> Actual Inspections
                        <span style="color: #dc3545; margin-left: 15px;">●</span> Minimum Required
                        (<?= $min_checks_per_month ?>/month)
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div style="margin: 30px 0;">
        <h3>Menu Utama</h3>
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
            <a href="<?= site_url('equipments') ?>"
                style="background: #28a745; color: white; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center;">
                <i class="fa fa-layer-group" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                Equipments
            </a>
            <a href="<?= site_url('master-equipment') ?>"
                style="background: #007bff; color: white; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center;">
                <i class="fa fa-cogs" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                Master Equipment
            </a>
            <a href="<?= site_url('master-checksheet') ?>"
                style="background: #6f42c1; color: white; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center;">
                <i class="fa fa-list-check" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                Master Checksheet
            </a>
            <a href="<?= site_url('location') ?>"
                style="background: #17a2b8; color: white; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center;">
                <i class="fa fa-map-marker-alt" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                Location
            </a>
            <a href="<?= site_url('report') ?>"
                style="background: #ffc107; color: white; padding: 20px; border-radius: 8px; text-decoration: none; text-align: center;">
                <i class="fa fa-chart-bar" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                Report
            </a>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Chart configuration and data
    const chartData = <?= json_encode($monthly_inspection_data ?? []) ?>;
    const equipmentSummary = <?= json_encode($equipment_summary ?? []) ?>;

    // Equipment configuration
    const equipmentTypes = {
        'APAR': { name: 'APAR', color: 'rgba(220, 53, 69, 0.8)', borderColor: 'rgba(220, 53, 69, 1)' },
        'HYDRANT': { name: 'Hydrant', color: 'rgba(0, 123, 255, 0.8)', borderColor: 'rgba(0, 123, 255, 1)' },
        'TANDU': { name: 'Tandu', color: 'rgba(40, 167, 69, 0.8)', borderColor: 'rgba(40, 167, 69, 1)' },
        'SCBA': { name: 'SCBA', color: 'rgba(255, 193, 7, 0.8)', borderColor: 'rgba(255, 193, 7, 1)' },
        'SLING': { name: 'Sling', color: 'rgba(111, 66, 193, 0.8)', borderColor: 'rgba(111, 66, 193, 1)' }
    };

    // Get equipment counts for minimum check calculation
    const equipmentCounts = {};
    if (equipmentSummary && Array.isArray(equipmentSummary)) {
        equipmentSummary.forEach(item => {
            if (!equipmentCounts[item.equipment_type]) {
                equipmentCounts[item.equipment_type] = 0;
            }
            equipmentCounts[item.equipment_type] += parseInt(item.total || 0);
        });
    }

    // Generate labels for the last 12 months
    const generateMonthLabels = () => {
        const labels = [];
        const now = new Date();
        for (let i = 11; i >= 0; i--) {
            const date = new Date(now.getFullYear(), now.getMonth() - i, 1);
            labels.push(date.toLocaleString('default', { month: 'short', year: '2-digit' }));
        }
        return labels;
    };

    const monthLabels = generateMonthLabels();

    // Create charts for each equipment type
    Object.keys(equipmentTypes).forEach(equipmentType => {
        const canvas = document.getElementById('chart' + equipmentType);
        if (!canvas) return;

        const config = equipmentTypes[equipmentType];
        const data = chartData[equipmentType] || [];
        const minChecksPerMonth = equipmentCounts[equipmentType] || 0;

        // Prepare data for the chart
        const inspectionData = new Array(12).fill(0);
        const minLineData = new Array(12).fill(minChecksPerMonth);

        // Fill actual inspection data
        if (Array.isArray(data)) {
            data.forEach(item => {
                // Calculate the correct month index based on the inspection date
                const currentYear = new Date().getFullYear();
                const currentMonth = new Date().getMonth() + 1; // JavaScript months are 0-indexed
                const itemYear = parseInt(item.year);
                const itemMonth = parseInt(item.month);

                // Calculate months difference from current month
                let monthsDiff = (currentYear - itemYear) * 12 + (currentMonth - itemMonth);
                let monthIndex = 11 - monthsDiff;

                if (monthIndex >= 0 && monthIndex < 12) {
                    inspectionData[monthIndex] = parseInt(item.inspection_count || 0);
                }
            });
        }

        // Create the chart
        new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Actual Inspections',
                        data: inspectionData,
                        backgroundColor: config.color,
                        borderColor: config.borderColor,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: config.borderColor,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    },
                    {
                        label: 'Minimum Required',
                        data: minLineData,
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: false
                    },
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: config.borderColor,
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#666'
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#666'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });
    });
</script>

<?php $this->load->view('layout/footer'); ?>