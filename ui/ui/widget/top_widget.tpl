<style>
    /* LIGHT MONOLITHIC THEME CSS - MOBILE OPTIMIZED */
    .nl-mono-box {
        background-color: #ffffff !important; /* Pristine White */
        color: #111111 !important;
        border-radius: 0 !important; /* Absolute sharp corners */
        border: 1px solid #e0e0e0;
        border-bottom: 3px solid #8b0000 !important; /* Deep blood red */
        position: relative;
        overflow: hidden;
        margin-bottom: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03) !important;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        min-height: 90px;
    }
    
    .nl-mono-box:hover {
        background-color: #fafafa !important;
        border-bottom: 3px solid #ff0000 !important; /* Ignites to bright red */
        box-shadow: 0 8px 25px rgba(255, 0, 0, 0.15) !important;
        transform: translateY(-3px); /* Magnetic lift effect */
    }

    .nl-mono-box .inner { 
        padding: 12px 15px !important; 
        padding-right: 45px !important; /* Protects text from hitting the icon */
    }
    
    .nl-mono-box h4 {
        font-size: 22px !important;
        font-weight: 800 !important;
        margin: 0 0 4px 0 !important;
        color: #111111 !important;
        letter-spacing: -0.5px;
        position: relative;
        z-index: 2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .nl-mono-box p {
        margin: 0 !important;
        font-size: 10px !important;
        color: #666666 !important;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 2;
        line-height: 1.2;
    }

    /* Uniform & Centered Icon Boundaries */
    .nl-mono-box .icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 12px;
        width: 32px;  /* Uniform horizontal */
        height: 32px; /* Uniform vertical */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px; /* Perfectly scales inside the box */
        color: rgba(0,0,0,0.05) !important; /* Faint elegant watermark */
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        z-index: 1;
    }

    .nl-mono-box:hover .icon {
        transform: translateY(-50%) scale(1.2) rotate(-5deg);
    }

    /* Vibrant Color Injections on Hover */
    .nl-mono-box:hover .ic-green  { color: #00b347 !important; text-shadow: 0 0 12px rgba(0,179,71,0.2); }
    .nl-mono-box:hover .ic-blue   { color: #0088cc !important; text-shadow: 0 0 12px rgba(0,136,204,0.2); }
    .nl-mono-box:hover .ic-yellow { color: #d4a000 !important; text-shadow: 0 0 12px rgba(212,160,0,0.2); }
    .nl-mono-box:hover .ic-purple { color: #9900cc !important; text-shadow: 0 0 12px rgba(153,0,204,0.2); }
    .nl-mono-box:hover .ic-cyan   { color: #00b3b3 !important; text-shadow: 0 0 12px rgba(0,179,179,0.2); }
    .nl-mono-box:hover .ic-orange { color: #cc5500 !important; text-shadow: 0 0 12px rgba(204,85,0,0.2); }
    .nl-mono-box:hover .ic-pink   { color: #cc0055 !important; text-shadow: 0 0 12px rgba(204,0,85,0.2); }
    .nl-mono-box:hover .ic-red    { color: #cc0000 !important; text-shadow: 0 0 12px rgba(204,0,0,0.2); }

    .nl-footer {
        background-color: #f1f1f1 !important;
        color: #444444 !important;
        display: block;
        padding: 6px 12px;
        font-size: 9px;
        text-transform: uppercase;
        font-family: 'Courier New', Courier, monospace;
        text-decoration: none;
        border-top: 1px solid #e0e0e0;
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }
    
    .nl-footer:hover {
        background-color: #b71c1c !important;
        color: #ffffff !important;
        text-decoration: none;
        border-top-color: #b71c1c;
    }

    /* Live Data Heartbeat Animation */
    .pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #ff0000;
        border-radius: 50%;
        margin-right: 6px;
        margin-bottom: 2px;
        box-shadow: 0 0 8px #ff0000;
        animation: pulseLight 1.5s infinite;
    }
    
    @keyframes pulseLight {
        0% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.5); }
        70% { box-shadow: 0 0 0 6px rgba(255, 0, 0, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 0, 0, 0); }
    }

    /* Extreme Mobile Optimization */
    @media (max-width: 767px) {
        .nl-mono-box { min-height: 75px; margin-bottom: 10px; }
        .nl-mono-box .inner { padding: 10px !important; padding-right: 35px !important; }
        .nl-mono-box h4 { font-size: 16px !important; }
        .nl-mono-box p { font-size: 8px !important; letter-spacing: 0px; }
        .nl-mono-box .icon { width: 24px; height: 24px; font-size: 22px; right: 8px; }
        .nl-footer { font-size: 8px; padding: 5px 10px; }
    }
</style>

<div class="row">

    {if in_array($_admin['user_type'],['SuperAdmin','Admin', 'Report'])}
        <div class="col-lg-3 col-xs-6">
            <div class="small-box nl-mono-box">
                <div class="inner">
                    <h4><sup>{$_c['currency_code']}</sup> {number_format($iday,0,$_c['dec_point'],$_c['thousands_sep'])}</h4>
                    <p>{Lang::T('Income Today')}</p>
                </div>
                <div class="icon ic-green">
                    <i class="fa fa-money"></i>
                </div>
                <a href="{Text::url('reports/by-date')}" class="nl-footer">Financials <i class="fa fa-arrow-right pull-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-xs-6">
            <div class="small-box nl-mono-box">
                <div class="inner">
                    <h4><sup>{$_c['currency_code']}</sup> {number_format($imonth,0,$_c['dec_point'],$_c['thousands_sep'])}</h4>
                    <p>{Lang::T('Income This Month')}</p>
                </div>
                <div class="icon ic-blue">
                    <i class="fa fa-calendar-check-o"></i>
                </div>
                <a href="{Text::url('reports/by-period')}" class="nl-footer">Monthly <i class="fa fa-arrow-right pull-right"></i></a>
            </div>
        </div>
    {/if}

    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$u_act} <span style="font-size: 12px; color: #999;">/ {$u_all-$u_act}</span></h4>
                <p>{Lang::T('Active')} / {Lang::T('Expired')}</p>
            </div>
            <div class="icon ic-yellow">
                <i class="fa fa-ticket"></i>
            </div>
            <a href="{Text::url('plan/list')}" class="nl-footer">Manage Subs <i class="fa fa-arrow-right pull-right"></i></a>
        </div>
    </div>
    
    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$c_all}</h4>
                <p>Total Customers</p>
            </div>
            <div class="icon ic-purple">
                <i class="fa fa-users"></i>
            </div>
            <a href="{Text::url('customers/list')}" class="nl-footer">Directory <i class="fa fa-arrow-right pull-right"></i></a>
        </div>
    </div>

    <!-- Row 2: Live Operations -->
    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4><span class="pulse-dot"></span>{$live_pppoe}</h4>
                <p>Live PPPoE</p>
            </div>
            <div class="icon ic-cyan">
                <i class="fa fa-plug"></i>
            </div>
            <a href="#" class="nl-footer">Uplink <i class="fa fa-terminal pull-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4><span class="pulse-dot"></span>{$live_hotspot}</h4>
                <p>Live Hotspot</p>
            </div>
            <div class="icon ic-orange">
                <i class="fa fa-wifi"></i>
            </div>
            <a href="#" class="nl-footer">Uplink <i class="fa fa-terminal pull-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$pppoe_expiring_5_days}</h4>
                <p>PPPoE Exp. (5d)</p>
            </div>
            <div class="icon ic-pink">
                <i class="fa fa-hourglass-half"></i>
            </div>
            <a href="{Text::url('customers/list')}" class="nl-footer">Impending <i class="fa fa-arrow-right pull-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$pppoe_expired}</h4>
                <p>PPPoE Expired</p>
            </div>
            <div class="icon ic-red">
                <i class="fa fa-user-times"></i>
            </div>
            <a href="{Text::url('customers/list')}" class="nl-footer">Inactive <i class="fa fa-arrow-right pull-right"></i></a>
        </div>
    </div>

    <!-- Row 3: Server Hardware Monitoring -->
    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$cpu_load}%</h4>
                <p>CPU Load</p>
            </div>
            <div class="icon ic-red">
                <i class="fa fa-microchip"></i>
            </div>
            <span class="nl-footer" style="cursor: default;">HW Metrics</span>
        </div>
    </div>

    <div class="col-lg-3 col-xs-6">
        <div class="small-box nl-mono-box">
            <div class="inner">
                <h4>{$mem_usage}%</h4>
                <p>RAM Usage</p>
            </div>
            <div class="icon ic-blue">
                <i class="fa fa-server"></i>
            </div>
            <span class="nl-footer" style="cursor: default;">HW Metrics</span>
        </div>
    </div>

</div>
