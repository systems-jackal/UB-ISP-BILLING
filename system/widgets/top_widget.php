<?php

class top_widget
{
    public function getWidget()
    {
        global $ui, $current_date, $start_date;

        // 1. Income Today
        $iday = ORM::for_table('tbl_transactions')
            ->where('recharged_on', $current_date)
            ->where_not_equal('method', 'Customer - Balance')
            ->where_not_equal('method', 'Recharge Balance - Administrator')
            ->sum('price');
        $ui->assign('iday', empty($iday) ? '0.00' : $iday);

        // 2. Income This Month
        $imonth = ORM::for_table('tbl_transactions')
            ->where_not_equal('method', 'Customer - Balance')
            ->where_not_equal('method', 'Recharge Balance - Administrator')
            ->where_gte('recharged_on', $start_date)
            ->where_lte('recharged_on', $current_date)->sum('price');
        $ui->assign('imonth', empty($imonth) ? '0.00' : $imonth);

        // 3. Active & Expired Overall
        $u_act = ORM::for_table('tbl_user_recharges')->where('status', 'on')->count();
        $u_all = ORM::for_table('tbl_user_recharges')->count();
        $ui->assign('u_act', empty($u_act) ? '0' : $u_act);
        $ui->assign('u_all', empty($u_all) ? '0' : $u_all);

        // 4. Total Customers Overall
        $c_all = ORM::for_table('tbl_customers')->count();
        $ui->assign('c_all', empty($c_all) ? '0' : $c_all);

        // 5. Server CPU Usage Calculation (Accurate via top / proc/stat)
        $cpu_load = 0;
        if (function_exists('shell_exec')) {
            // Run Ubuntu-native top command in batch mode (1 iteration)
            $top = @shell_exec("top -bn1 | grep 'Cpu(s)'");
            if ($top && preg_match('/([0-9\.]+)\s+id/', $top, $matches)) {
                // Subtract idle percentage from 100 to get exact CPU usage
                $cpu_load = round(100 - (float)$matches[1], 1);
            } else {
                // Fallback to reading raw stat data if top fails
                $stat1 = @file('/proc/stat');
                usleep(100000); // 100ms baseline
                $stat2 = @file('/proc/stat');
                if($stat1 && $stat2) {
                    $info1 = explode(" ", preg_replace("!cpu +!", "", $stat1[0]));
                    $info2 = explode(" ", preg_replace("!cpu +!", "", $stat2[0]));
                    $dif = [
                        'user' => $info2[0] - $info1[0],
                        'nice' => $info2[1] - $info1[1],
                        'sys'  => $info2[2] - $info1[2],
                        'idle' => $info2[3] - $info1[3]
                    ];
                    $total = array_sum($dif);
                    if ($total > 0) {
                        $cpu_load = round(100 * ($total - $dif['idle']) / $total, 1);
                    }
                }
            }
        }
        $ui->assign('cpu_load', $cpu_load);

        // 6. Server Memory Usage Calculation (Accurate via free -m)
        $mem_usage = 0;
        if (function_exists('shell_exec')) {
            // Run Ubuntu-native free memory command
            $free = @shell_exec("free -m");
            if ($free) {
                $lines = explode("\n", trim($free));
                if (isset($lines[1])) {
                    // Extract data from the 'Mem:' line
                    $mem_parts = preg_split('/\s+/', $lines[1]);
                    // Modern Linux: Mem: total used free shared buff/cache available
                    if (isset($mem_parts[1]) && isset($mem_parts[6])) {
                        $total = (float)$mem_parts[1];
                        $available = (float)$mem_parts[6];
                        if ($total > 0) {
                            $mem_usage = round((($total - $available) / $total) * 100, 1);
                        }
                    } elseif (isset($mem_parts[1]) && isset($mem_parts[2])) {
                        // Older Linux fallback
                        $total = (float)$mem_parts[1];
                        $used = (float)$mem_parts[2];
                        if ($total > 0) {
                            $mem_usage = round(($used / $total) * 100, 1);
                        }
                    }
                }
            }
        }
        $ui->assign('mem_usage', $mem_usage);

        // 7 & 8. Live PPPoE and Hotspot Connected Clients
        $live_pppoe = 0;
        $live_hotspot = 0;
        try {
            $routers = ORM::for_table('tbl_routers')->where('enabled', '1')->find_array();
            foreach ($routers as $router) {
                $ip_port = explode(':', $router['ip_address']);
                $ip = $ip_port[0];
                $port = isset($ip_port[1]) ? (int)$ip_port[1] : 8728;
                
                $is_open = false;
                if (function_exists('fsockopen')) {
                    $fp = @fsockopen($ip, $port, $errno, $errstr, 1);
                    if ($fp) {
                        $is_open = true;
                        fclose($fp);
                    }
                } else {
                    $is_open = true;
                }
                
                if ($is_open) {
                    try {
                        $client = new \PEAR2\Net\RouterOS\Client($ip, $router['username'], $router['password'], $port);
                        
                        $reqP = new \PEAR2\Net\RouterOS\Request('/ppp/active/print');
                        $reqP->setArgument('.proplist', '.id');
                        $resP = $client->sendSync($reqP);
                        foreach ($resP as $r) {
                            if ($r->getType() === \PEAR2\Net\RouterOS\Response::TYPE_DATA) $live_pppoe++;
                        }

                        $reqH = new \PEAR2\Net\RouterOS\Request('/ip/hotspot/active/print');
                        $reqH->setArgument('.proplist', '.id');
                        $resH = $client->sendSync($reqH);
                        foreach ($resH as $r) {
                            if ($r->getType() === \PEAR2\Net\RouterOS\Response::TYPE_DATA) $live_hotspot++;
                        }
                    } catch (\Exception $e) {}
                }
            }
        } catch (\Exception $e) {}
        $ui->assign('live_pppoe', $live_pppoe);
        $ui->assign('live_hotspot', $live_hotspot);

        // 9. PPPoE Customers Expiring in 5 Days
        $pppoe_expiring_5_days = ORM::for_table('tbl_user_recharges')
            ->where('type', 'PPPOE')
            ->where('status', 'on')
            ->where_raw("expiration BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 5 DAY)")
            ->count();
        $ui->assign('pppoe_expiring_5_days', $pppoe_expiring_5_days);

        // 10. Expired PPPoE Clients
        $pppoe_all = ORM::for_table('tbl_user_recharges')->where('type', 'PPPOE')->count();
        $pppoe_act = ORM::for_table('tbl_user_recharges')->where('type', 'PPPOE')->where('status', 'on')->count();
        $pppoe_expired = $pppoe_all - $pppoe_act;
        $ui->assign('pppoe_expired', $pppoe_expired);

        return $ui->fetch('widget/top_widget.tpl');
    }
}
