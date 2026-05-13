<?php
include 'config.php';
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Helper to get settings
function getSettingValue($mysqli, $setting)
{
    $query = $mysqli->prepare("SELECT value FROM tbl_appconfig WHERE setting = ?");
    $query->bind_param("s", $setting);
    $query->execute();
    $result = $query->get_result();
    if ($row = $result->fetch_assoc()) {
        return $row['value'];
    }
    return '';
}

// Fetch configs
$hotspotTitle = getSettingValue($mysqli, 'hotspot_title');
$description = getSettingValue($mysqli, 'description');
$phone = getSettingValue($mysqli, 'phone');
$company = getSettingValue($mysqli, 'CompanyName');
$color_scheme = getSettingValue($mysqli, 'color_scheme');
$shape = getSettingValue($mysqli, 'shape_selector');
$auto_manual_display = getSettingValue($mysqli, 'auto_manual_display');
$routerId = getSettingValue($mysqli, 'router_id');
$routerName = getSettingValue($mysqli, 'router_name');

// Shape Logic
$shape_card_class = $shape ?: 'rounded-lg';
// Ensure shape matches Tailwind class if it was stored as old value
if ($shape == 'square') $shape_card_class = 'rounded-none';
if ($shape == 'rectangle') $shape_card_class = 'rounded-lg';
if ($shape == 'circle') $shape_card_class = 'rounded-3xl';
if ($shape == 'oval') $shape_card_class = 'rounded-[2rem]';


// Fetch available plans (for manual mode)
$planQuery = "SELECT id, name_plan, price, validity, validity_unit FROM tbl_plans WHERE routers = ? AND type = 'Hotspot'";
$planStmt = $mysqli->prepare($planQuery);
$planStmt->bind_param("s", $routerName);
$planStmt->execute();
$planResult = $planStmt->get_result();

// Start HTML Construction
$htmlContent = "<!DOCTYPE html>\n";
$htmlContent .= "<html lang=\"en\">\n";
$htmlContent .= "<head>\n";
$htmlContent .= "    <meta charset=\"UTF-8\">\n";
$htmlContent .= "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no\">\n";
$htmlContent .= "    <meta http-equiv=\"X-UA-Compatible\" content=\"ie=edge\">\n";
$htmlContent .= "    <title>" . htmlspecialchars($hotspotTitle) . " - Login</title>\n";
$htmlContent .= "    <!-- Tailwind via CDN -->\n";
$htmlContent .= "    <script src=\"https://cdn.tailwindcss.com\"></script>\n";
$htmlContent .= "    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">\n";
$htmlContent .= "    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap\" rel=\"stylesheet\">\n";
$htmlContent .= "    <script src=\"https://cdn.jsdelivr.net/npm/sweetalert2@11\"></script>\n";

// Theme Configuration Script - DEFINING ALL CUSTOM COLORS
$htmlContent .= "    <script>\n";
$htmlContent .= "        tailwind.config = {\n";
$htmlContent .= "            theme: {\n";
$htmlContent .= "                extend: {\n";
$htmlContent .= "                    fontFamily: { sans: ['Inter', 'sans-serif'] },\n";
$htmlContent .= "                    colors: {\n";
$htmlContent .= "                        christmas: { 500: '#ef4444', 600: '#dc2626' },\n";
$htmlContent .= "                        forest: { 50: '#f0fdf4', 500: '#22c55e', 600: '#16a34a', 800: '#166534', 900: '#14532d' },\n";
$htmlContent .= "                        gold: { 500: '#eab308', 600: '#ca8a04' },\n";
$htmlContent .= "                        cyber: { 500: '#d946ef', 600: '#c026d3', 900: '#701a75', dark: '#0f172a' },\n";
$htmlContent .= "                        cyberpunk: { 500: '#d946ef', 600: '#c026d3' },\n"; 
$htmlContent .= "                        coffee: { 50: '#fffbeb', 100: '#fef3c7', 500: '#d97706', 600: '#b45309', 800: '#92400e', 900: '#78350f' },\n";
$htmlContent .= "                        midnight: { 600: '#312e81', 800: '#1e293b', 900: '#0f172a' },\n"; 
$htmlContent .= "                        oceanic: { 500: '#06b6d4', 600: '#0891b2', 900: '#164e63' },\n";
$htmlContent .= "                        ocean: { 500: '#06b6d4', 600: '#0891b2', 900: '#164e63' },\n"; 
$htmlContent .= "                        halloween: { 600: '#f97316', orange: '#f97316', purple: '#9333ea', black: '#1a1a1a' },\n"; 
$htmlContent .= "                        cherry: { 50: '#fff1f2', 100: '#ffe4e6', 500: '#fb7185', 600: '#f43f5e', 900: '#881337' },\n";
$htmlContent .= "                        cherry_blossom: { 600: '#f43f5e' },\n"; 
$htmlContent .= "                        luxury: { 600: '#ca8a04', 900: '#000000' },\n"; 
$htmlContent .= "                        retro: { 600: '#db2777' },\n"; 
$htmlContent .= "                        autumn: { 600: '#ea580c' },\n"; 
$htmlContent .= "                        spring: { 600: '#65a30d' },\n"; 
$htmlContent .= "                        winter: { 600: '#0284c7' },\n"; 
$htmlContent .= "                        sunset: { 600: '#db2777' },\n"; 
$htmlContent .= "                        corporate: { 600: '#334155' },\n"; 
$htmlContent .= "                        black: { 50: '#f9fafb', 100: '#f3f4f6', 500: '#111827', 600: '#000000', 800: '#374151', 900: '#111827' },\n";
$htmlContent .= "                        monolithic: { 500: '#ff0000', 600: '#8b0000', 800: '#141414', 900: '#070707', 950: '#050505' },\n";
$htmlContent .= "                    }\n";
$htmlContent .= "                }\n";
$htmlContent .= "            }\n";
$htmlContent .= "        }\n";
$htmlContent .= "    </script>\n";

// CSS Enhancements (Snow effect, Glassmorphism, Neon)
$htmlContent .= "    <style>\n";
$htmlContent .= "        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }\n";
$htmlContent .= "        .glass-dark { background: rgba(17, 24, 39, 0.95); backdrop-filter: blur(10px); color: #e5e7eb; }\n"; 
$htmlContent .= "        .glass-neon { background: rgba(0, 0, 0, 0.8); backdrop-filter: blur(15px); border: 1px solid rgba(217, 70, 239, 0.3); box-shadow: 0 0 20px rgba(217, 70, 239, 0.2); }\n";
$htmlContent .= "        .glass-gold { background: rgba(0, 0, 0, 0.9); border: 1px solid #ca8a04; }\n";
$htmlContent .= "        .animate-float { animation: float 6s ease-in-out infinite; }\n";
$htmlContent .= "        /* Custom Scrollbar for Plans List */\n";
$htmlContent .= "        ::-webkit-scrollbar { width: 6px; }\n";
$htmlContent .= "        ::-webkit-scrollbar-track { background: transparent; }\n";
$htmlContent .= "        ::-webkit-scrollbar-thumb { background: rgba(156, 163, 175, 0.5); border-radius: 3px; }\n";
$htmlContent .= "        ::-webkit-scrollbar-thumb:hover { background: rgba(107, 114, 128, 0.8); }\n";
$htmlContent .= "        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }\n";
// Snow CSS
if ($color_scheme == 'christmas' || $color_scheme == 'winter') {
    $htmlContent .= "        .snowflake { position: fixed; top: -10%; z-index: 9999; user-select: none; cursor: default; animation-name: snowflakes-fall, snowflakes-shake-index; animation-duration: 10s, 3s; animation-timing-function: linear, ease-in-out; animation-iteration-count: infinite, infinite; animation-play-state: running, running; color: #FFF; font-size: 1.5em; opacity: 0.8; }\n";
    $htmlContent .= "        @keyframes snowflakes-fall { 0% { top: -10%; } 100% { top: 100%; } }\n";
    $htmlContent .= "        @keyframes snowflakes-shake-index { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(80px); } }\n";
}
// Cyberpunk Grid
if ($color_scheme == 'cyberpunk') {
    $htmlContent .= "        body::before { content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06)); z-index: -1; background-size: 100% 2px, 3px 100%; }\n";
}
// Retro Grid
if ($color_scheme == 'retro') {
    $htmlContent .= "        body::before { content: ''; position: fixed; bottom: 0; left: 0; width: 100%; height: 50vh; background: linear-gradient(transparent 50%, rgba(219, 39, 119, 0.1) 50%), linear-gradient(90deg, transparent 50%, rgba(219, 39, 119, 0.1) 50%); background-size: 40px 40px; transform: perspective(500px) rotateX(60deg); z-index: -1; pointer-events: none; }\n";
}
$htmlContent .= "    </style>\n";
$htmlContent .= "</head>\n";

// Base UI Config Variables
$bgGradient = "from-blue-600 to-blue-800"; 
$btnColor = "bg-blue-600 hover:bg-blue-700 text-white shadow-lg transition-transform hover:scale-105";
$textColor = "text-blue-900";
$accentColor = "text-blue-600";
$cardBg = "glass"; 
$headerClass = "glass border-b border-gray-200/20"; 
$planCardBg = "bg-white hover:bg-gray-50 border border-transparent";
$planTextPrimary = "text-gray-800";
$planTextSecondary = "text-gray-500";
$inputClass = "shadow-sm bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 rounded-lg";
$loginBorderClass = "border-blue-600";

// Dynamic Theme Logic
switch ($color_scheme) {
    // Standards
    case 'green': 
        $bgGradient = "from-green-600 to-teal-800"; $btnColor = "bg-green-600 hover:bg-green-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-green-900"; $accentColor = "text-green-600"; $headerClass = "bg-green-800/90 backdrop-blur-md border-b border-green-600 shadow-sm"; $loginBorderClass = "border-green-600";
        break;
    case 'red': 
        $bgGradient = "from-red-600 to-rose-800"; $btnColor = "bg-red-600 hover:bg-red-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-red-900"; $accentColor = "text-red-600"; $headerClass = "bg-red-800/90 backdrop-blur-md border-b border-red-600 shadow-sm"; $loginBorderClass = "border-red-600";
        break;
    case 'orange': 
        $bgGradient = "from-orange-500 to-red-600"; $btnColor = "bg-orange-600 hover:bg-orange-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-orange-900"; $accentColor = "text-orange-600"; $headerClass = "bg-orange-700/90 backdrop-blur-md border-b border-orange-500 shadow-sm"; $loginBorderClass = "border-orange-600";
        break;
    case 'pink': 
        $bgGradient = "from-pink-500 to-rose-600"; $btnColor = "bg-pink-600 hover:bg-pink-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-pink-900"; $accentColor = "text-pink-600"; $headerClass = "bg-pink-700/90 backdrop-blur-md border-b border-pink-500 shadow-sm"; $loginBorderClass = "border-pink-600";
        break;
    case 'purple': 
        $bgGradient = "from-purple-600 to-indigo-800"; $btnColor = "bg-purple-600 hover:bg-purple-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-purple-900"; $accentColor = "text-purple-600"; $headerClass = "bg-purple-800/90 backdrop-blur-md border-b border-purple-600 shadow-sm"; $loginBorderClass = "border-purple-600";
        break;
    case 'teal': 
        $bgGradient = "from-teal-500 to-cyan-700"; $btnColor = "bg-teal-600 hover:bg-teal-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-teal-900"; $accentColor = "text-teal-600"; $headerClass = "bg-teal-800/90 backdrop-blur-md border-b border-teal-600 shadow-sm"; $loginBorderClass = "border-teal-600";
        break;
    case 'cyan': 
        $bgGradient = "from-cyan-500 to-blue-600"; $btnColor = "bg-cyan-600 hover:bg-cyan-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-cyan-900"; $accentColor = "text-cyan-600"; $headerClass = "bg-cyan-700/90 backdrop-blur-md border-b border-cyan-500 shadow-sm"; $loginBorderClass = "border-cyan-600";
        break;
    case 'lime': 
        $bgGradient = "from-lime-500 to-green-700"; $btnColor = "bg-lime-600 hover:bg-lime-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-lime-900"; $accentColor = "text-lime-700"; $headerClass = "bg-lime-700/90 backdrop-blur-md border-b border-lime-500 shadow-sm"; $loginBorderClass = "border-lime-600";
        break;
    case 'indigo': 
        $bgGradient = "from-indigo-600 to-purple-800"; $btnColor = "bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-indigo-900"; $accentColor = "text-indigo-600"; $headerClass = "bg-indigo-800/90 backdrop-blur-md border-b border-indigo-600 shadow-sm"; $loginBorderClass = "border-indigo-600";
        break;
    case 'rose': 
        $bgGradient = "from-rose-500 to-pink-700"; $btnColor = "bg-rose-600 hover:bg-rose-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-rose-900"; $accentColor = "text-rose-600"; $headerClass = "bg-rose-800/90 backdrop-blur-md border-b border-rose-600 shadow-sm"; $loginBorderClass = "border-rose-600";
        break;
    case 'slate': 
        $bgGradient = "from-slate-600 to-slate-800"; $btnColor = "bg-slate-600 hover:bg-slate-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-slate-900"; $accentColor = "text-slate-600"; $headerClass = "bg-slate-800/90 backdrop-blur-md border-b border-slate-600 shadow-sm"; $loginBorderClass = "border-slate-600";
        break;
    case 'gray': 
        $bgGradient = "from-gray-600 to-gray-800"; $btnColor = "bg-gray-700 hover:bg-gray-800 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-gray-900"; $accentColor = "text-gray-700"; $headerClass = "bg-gray-800/90 backdrop-blur-md border-b border-gray-600 shadow-sm"; $loginBorderClass = "border-gray-600";
        break;
    
    // Themes
    case 'black': 
        $bgGradient = "from-black via-gray-900 to-gray-800"; 
        $btnColor = "bg-gray-700 hover:bg-gray-600 border border-gray-600 text-white shadow-lg transition-transform hover:scale-105"; 
        $textColor = "text-gray-200"; 
        $accentColor = "text-white"; 
        $cardBg = "glass-dark text-gray-200";
        $headerClass = "bg-black/90 backdrop-blur-md border-b border-gray-800 shadow-sm";
        $planCardBg = "bg-gray-800 hover:bg-gray-700 border border-gray-700";
        $planTextPrimary = "text-gray-100";
        $planTextSecondary = "text-gray-400";
        $inputClass = "shadow-sm bg-gray-800 border border-gray-700 text-white focus:ring-gray-400 focus:border-gray-400 rounded-lg";
        $loginBorderClass = "border-gray-500";
        break;
        
    case 'ultimate_monolithic':
        $bgGradient = "from-[#050505] via-[#0a0a0a] to-[#000000]";
        $btnColor = "bg-monolithic-600 hover:bg-monolithic-500 text-white border border-[#4a0000] shadow-[0_0_15px_rgba(139,0,0,0.4)] hover:shadow-[0_0_25px_rgba(255,0,0,0.8)] uppercase tracking-widest font-black rounded-none";
        $textColor = "text-gray-300";
        $accentColor = "text-monolithic-500";
        $cardBg = "bg-[#070707] border border-monolithic-800 border-t-4 border-t-[#8b0000] shadow-[0_15px_40px_rgba(0,0,0,0.95)] text-white";
        $headerClass = "bg-[#050505]/95 backdrop-blur-md border-b-2 border-monolithic-600 shadow-[0_4px_20px_rgba(0,0,0,0.9)]";
        $shape_card_class = "rounded-none"; // Absolute override
        $planCardBg = "bg-[#0a0a0a] hover:bg-[#111111] border border-[#1c1c1c] hover:border-monolithic-600";
        $planTextPrimary = "text-white";
        $planTextSecondary = "text-gray-400";
        $inputClass = "bg-[#0c0c0c] border border-[#222] text-white focus:ring-monolithic-500 focus:border-monolithic-500 rounded-none";
        $loginBorderClass = "border-[#8b0000]";
        break;

    case 'christmas': 
        $bgGradient = "from-christmas-600 to-forest-800"; $btnColor = "bg-christmas-600 hover:bg-christmas-500 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-christmas-900"; $accentColor = "text-christmas-600"; $cardBg = "bg-white/95 border-2 border-gold-500"; $headerClass = "bg-christmas-600/95 backdrop-blur-md border-b border-gold-500 shadow-sm"; $loginBorderClass = "border-red-500";
        break;
        
    case 'cyberpunk':
        $bgGradient = "from-cyber-dark via-purple-900 to-blue-900";
        $btnColor = "bg-cyber-600 hover:bg-cyber-500 shadow-[0_0_15px_rgba(217,70,239,0.5)] text-white shadow-lg transition-transform hover:scale-105";
        $textColor = "text-cyber-500";
        $accentColor = "text-cyan-400";
        $cardBg = "glass-neon text-white"; 
        $headerClass = "bg-cyber-dark/90 backdrop-blur-md border-b border-cyber-500 shadow-[0_0_10px_rgba(217,70,239,0.3)]";
        $planCardBg = "bg-gray-900 hover:bg-gray-800 border border-purple-500/50";
        $planTextPrimary = "text-white";
        $planTextSecondary = "text-gray-300";
        $inputClass = "shadow-sm bg-gray-900 border border-purple-500/50 text-white focus:ring-purple-500 focus:border-purple-500 rounded-lg";
        $loginBorderClass = "border-purple-500";
        break;

    case 'oceanic':
        $bgGradient = "from-ocean-500 via-ocean-600 to-ocean-900"; $btnColor = "bg-ocean-600 hover:bg-ocean-500 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-ocean-900"; $accentColor = "text-ocean-600"; $headerClass = "bg-ocean-800/90 backdrop-blur-md border-b border-ocean-500 shadow-sm"; $loginBorderClass = "border-cyan-600";
        break;

    case 'sunset':
        $bgGradient = "from-orange-500 via-red-500 to-purple-600"; $btnColor = "bg-gradient-to-r from-orange-500 to-pink-600 hover:from-orange-600 hover:to-pink-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-purple-900"; $accentColor = "text-orange-600"; $headerClass = "bg-purple-900/80 backdrop-blur-md border-b border-orange-500 shadow-sm"; $loginBorderClass = "border-orange-500";
        break;

    case 'forest':
        $bgGradient = "from-forest-500 to-forest-900"; $btnColor = "bg-forest-500 hover:bg-forest-800 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-forest-900"; $accentColor = "text-forest-500"; $headerClass = "bg-forest-900/90 backdrop-blur-md border-b border-forest-500 shadow-sm"; $loginBorderClass = "border-green-600";
        break;

    case 'midnight':
        $bgGradient = "from-midnight-800 to-black"; $btnColor = "bg-indigo-900 hover:bg-indigo-800 border border-indigo-500 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-indigo-900";  $accentColor = "text-indigo-800"; $headerClass = "bg-midnight-900/95 backdrop-blur-md border-b border-indigo-800 shadow-sm"; $loginBorderClass = "border-indigo-600";
        break;

    case 'coffee':
        $bgGradient = "from-coffee-600 to-coffee-900"; $btnColor = "bg-coffee-600 hover:bg-coffee-800 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-coffee-900"; $accentColor = "text-coffee-600"; $headerClass = "bg-coffee-900/90 backdrop-blur-md border-b border-coffee-600 shadow-sm"; $loginBorderClass = "border-orange-800";
        break;
    
    case 'corporate':
        $bgGradient = "from-slate-700 via-blue-900 to-slate-900"; $btnColor = "bg-blue-900 hover:bg-slate-800 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-slate-900"; $accentColor = "text-blue-900"; $headerClass = "bg-slate-900/90 backdrop-blur-md border-b border-slate-600 shadow-sm"; $loginBorderClass = "border-slate-800";
        break;

    case 'halloween':
        $bgGradient = "from-halloween-orange to-halloween-purple"; $btnColor = "bg-halloween-black hover:bg-gray-900 border border-halloween-orange text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-gray-900"; $accentColor = "text-halloween-purple"; $headerClass = "bg-halloween-black/90 backdrop-blur-md border-b border-halloween-orange shadow-sm"; $loginBorderClass = "border-orange-500";
        break;

    case 'cherry_blossom':
        $bgGradient = "from-cherry-100 to-cherry-500"; $btnColor = "bg-cherry-600 hover:bg-cherry-900 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-cherry-900"; $accentColor = "text-cherry-600"; $headerClass = "bg-cherry-600/90 backdrop-blur-md border-b border-cherry-400 shadow-sm"; $loginBorderClass = "border-rose-400";
        break;

    case 'retro':
        $bgGradient = "from-indigo-900 via-purple-900 to-pink-900"; $btnColor = "bg-pink-600 hover:bg-pink-500 border-b-4 border-pink-800 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-purple-900"; $accentColor = "text-pink-600"; $headerClass = "bg-indigo-900/90 backdrop-blur-md border-b border-pink-500 shadow-sm"; $loginBorderClass = "border-pink-500";
        break;
        
    case 'luxury':
        $bgGradient = "from-black via-neutral-900 to-yellow-900";
        $btnColor = "bg-yellow-700 hover:bg-yellow-600 text-black shadow-lg transition-transform hover:scale-105";
        $textColor = "text-yellow-900";
        $accentColor = "text-yellow-700";
        $cardBg = "glass-gold bg-black/80 text-yellow-500";
        $headerClass = "bg-black/95 backdrop-blur-md border-b border-yellow-600 shadow-sm";
        $planCardBg = "bg-black hover:bg-gray-900 border border-yellow-600/50";
        $planTextPrimary = "text-yellow-500";
        $planTextSecondary = "text-yellow-700";
        $inputClass = "shadow-sm bg-black border border-yellow-600/50 text-yellow-500 focus:ring-yellow-600 focus:border-yellow-600 rounded-lg";
        $loginBorderClass = "border-yellow-600";
        break;
    
    case 'autumn':
        $bgGradient = "from-orange-700 via-red-800 to-yellow-900"; $btnColor = "bg-orange-700 hover:bg-orange-600 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-orange-900"; $accentColor = "text-orange-700"; $headerClass = "bg-orange-900/90 backdrop-blur-md border-b border-orange-600 shadow-sm"; $loginBorderClass = "border-orange-700";
        break;
        
    case 'spring':
        $bgGradient = "from-lime-400 via-green-500 to-emerald-600"; $btnColor = "bg-lime-600 hover:bg-lime-500 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-lime-900"; $accentColor = "text-lime-700"; $headerClass = "bg-green-700/90 backdrop-blur-md border-b border-lime-500 shadow-sm"; $loginBorderClass = "border-lime-500";
        break;

    case 'winter':
        $bgGradient = "from-cyan-100 via-sky-300 to-blue-500"; $btnColor = "bg-sky-600 hover:bg-sky-500 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-sky-900"; $accentColor = "text-sky-600"; $headerClass = "bg-sky-600/90 backdrop-blur-md border-b border-sky-400 shadow-sm"; $loginBorderClass = "border-sky-500";
        break;

    case 'blue': default: 
        $bgGradient = "from-blue-600 to-indigo-800"; $btnColor = "bg-blue-600 hover:bg-blue-700 text-white shadow-lg transition-transform hover:scale-105"; $textColor = "text-blue-900"; $accentColor = "text-blue-600"; $headerClass = "bg-blue-800/90 backdrop-blur-md border-b border-blue-600 shadow-sm"; $loginBorderClass = "border-blue-600";
        break;
}

// Global Override for Dark Mode themes to ensure general body text readability
$bodyTextClass = "text-gray-800";
if (in_array($color_scheme, ['cyberpunk', 'luxury', 'black', 'ultimate_monolithic'])) $bodyTextClass = "text-gray-100";

$htmlContent .= "<body class=\"font-sans antialiased " . $bodyTextClass . " bg-gray-50 bg-gradient-to-br " . $bgGradient . " min-h-screen flex flex-col relative overflow-x-hidden\">\n";

// Snowflakes Structure
if ($color_scheme == 'christmas' || $color_scheme == 'winter') {
    $htmlContent .= "<div class=\"snowflakes\" aria-hidden=\"true\">\n";
    for ($i = 0; $i < 10; $i++) { $htmlContent .= "  <div class=\"snowflake\">❅</div>\n"; }
    $htmlContent .= "</div>\n";
}

// HEADER
$htmlContent .= "<nav class=\"fixed w-full z-20 top-0 start-0 " . $headerClass . "\">\n";
$htmlContent .= "  <div class=\"max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4\">\n";
$htmlContent .= "    <a href=\"#\" class=\"flex items-center space-x-3 rtl:space-x-reverse\">\n";
$htmlContent .= "        <div class=\"p-2 bg-white/20 " . ($color_scheme == 'ultimate_monolithic' ? 'rounded-none' : 'rounded-full') . "\"><i class=\"fa fa-wifi text-2xl text-white\"></i></div>\n";
$htmlContent .= "        <span class=\"self-center text-xl " . ($color_scheme == 'ultimate_monolithic' ? 'font-black tracking-wider uppercase' : 'font-bold') . " whitespace-nowrap text-white\">" . htmlspecialchars($hotspotTitle) . "</span>\n";
$htmlContent .= "    </a>\n";
$htmlContent .= "  </div>\n";
$htmlContent .= "</nav>\n";

// MAIN CONTAINER
$htmlContent .= "<main class=\"flex-grow container mx-auto px-4 pt-24 pb-12 flex flex-col items-center justify-center\">\n";

// TAGLINE
$htmlContent .= "  <div class=\"text-center mb-10 text-white drop-shadow-md\">\n";
$htmlContent .= "    <h1 class=\"text-2xl md:text-4xl " . ($color_scheme == 'ultimate_monolithic' ? 'font-black uppercase tracking-wide' : 'font-extrabold') . " mb-4\">" . htmlspecialchars($description) . "</h1>\n";
$htmlContent .= "    <p class=\"text-lg opacity-90\">Fast, Reliable, Secure Internet Access</p>\n";
$htmlContent .= "  </div>\n";

// GRID LAYOUT (Plans Left, Login Right for Desktop)
$htmlContent .= "  <div class=\"grid grid-cols-1 lg:grid-cols-12 gap-8 w-full max-w-7xl\">\n";

// LEFT COLUMN: PLANS & PHONE LOGIN (Replaced Voucher)
$htmlContent .= "    <div class=\"lg:col-span-7 space-y-8\">\n";

// PHONE LOGIN CARD
$htmlContent .= "      <div class=\"" . $cardBg . " p-6 md:p-8 " . $shape_card_class . " relative overflow-hidden group\">\n";
$htmlContent .= "        <div class=\"absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity\"><i class=\"fa fa-phone-alt text-8xl\"></i></div>\n";
$htmlContent .= "        <h3 class=\"text-2xl font-bold " . (in_array($color_scheme, ['cyberpunk', 'luxury', 'black', 'ultimate_monolithic']) ? 'text-white' : $textColor) . " mb-2\"><i class=\"fa fa-sign-in-alt mr-2\"></i>Already have a plan?</h3>\n";
$htmlContent .= "        <p class=\"" . (in_array($color_scheme, ['cyberpunk', 'black', 'ultimate_monolithic']) ? 'text-gray-400' : 'text-gray-600') . " mb-4\">Login with your phone number to reconnect instantly.</p>\n";
$htmlContent .= "        <form onsubmit=\"event.preventDefault(); handlePhoneLogin();\" class=\"flex flex-col sm:flex-row gap-3\">\n";
$htmlContent .= "          <input type=\"tel\" id=\"login_phone\" class=\"flex-grow block p-3 outline-none " . $inputClass . "\" placeholder=\"0712 345 678\" required>\n";
$htmlContent .= "          <button type=\"submit\" class=\"" . $btnColor . " px-6 py-3\">\n";
$htmlContent .= "            Login\n";
$htmlContent .= "          </button>\n";
$htmlContent .= "        </form>\n";
$htmlContent .= "        <p id=\"phoneLoginMessage\" class=\"mt-2 text-sm font-semibold text-center h-5\"></p>\n";
$htmlContent .= "      </div>\n";

// PLANS GRID
$htmlContent .= "      <div>\n";
$htmlContent .= "        <h3 class=\"text-white text-2xl font-bold mb-4 flex items-center\"><i class=\"fa fa-tags mr-3\"></i>Available Plans</h3>\n";
$htmlContent .= "        <div>\n";
$htmlContent .= "            <div id=\"plansContainer\" class=\"grid grid-cols-2 gap-3 md:gap-4\">\n";

// Manual Mode Plans
if ($auto_manual_display == 'manual') {
    while ($plan = $planResult->fetch_assoc()) {
        $htmlContent .= "          <div onclick=\"handlePhoneNumberSubmission(event, '" . $plan['id'] . "', '" . $routerId . "')\" class=\"cursor-pointer " . $planCardBg . " " . $shape_card_class . " p-3 md:p-6 shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden\">\n";
        $htmlContent .= "            <div class=\"flex justify-between items-start\">\n";
        $htmlContent .= "              <div>\n";
        $htmlContent .= "                <h4 class=\"text-sm md:text-xl font-bold " . $planTextPrimary . "\">" . htmlspecialchars($plan['name_plan']) . "</h4>\n";
        // To maintain dynamic color logic from original script for generic themes, but override for monolithic.
        $safeColor = ($color_scheme == 'ultimate_monolithic') ? 'monolithic' : "\${safeColor}"; // PHP injection safety
        $priceClass = ($color_scheme == 'ultimate_monolithic') ? 'text-monolithic-500' : "text-{$color_scheme}-600";
        $htmlContent .= "                <div class=\"mt-1 md:mt-2 text-lg md:text-3xl font-extrabold " . $priceClass . "\"><span class='text-xs md:text-sm align-top'>" . htmlspecialchars($currency) . "</span> " . htmlspecialchars($plan['price']) . "</div>\n";
        $htmlContent .= "              </div>\n";
        $badgeClass = ($color_scheme == 'ultimate_monolithic') ? "bg-monolithic-900 text-monolithic-500 border border-monolithic-600 rounded-none" : "bg-blue-100 text-blue-800 rounded";
        $htmlContent .= "              <div class=\"" . $badgeClass . " text-[10px] md:text-xs font-semibold px-2 py-0.5\">" . htmlspecialchars($plan['validity']) . " " . htmlspecialchars($plan['validity_unit']) . "</div>\n";
        $htmlContent .= "            </div>\n";
        $planBtnClass = ($color_scheme == 'ultimate_monolithic') ? "bg-monolithic-600 hover:bg-monolithic-500 uppercase tracking-wide font-black" : "bg-blue-600 hover:bg-blue-700 font-bold";
        $htmlContent .= "            <button class=\"mt-3 md:mt-4 w-full text-white py-1.5 md:py-2 px-4 text-xs md:text-base transition " . $planBtnClass . " " . $shape_card_class . "\">Select</button>\n";
        $htmlContent .= "          </div>\n";
    }
}
$htmlContent .= "            </div>\n"; 
$htmlContent .= "        </div>\n"; 
$htmlContent .= "      </div>\n"; 
$htmlContent .= "    </div>\n"; 

// RIGHT COLUMN: LOGIN & MPESA
$htmlContent .= "    <div class=\"lg:col-span-5 space-y-6\">\n";

// MPESA SECTION
$htmlContent .= "      <div class=\"" . $cardBg . " p-6 " . $shape_card_class . "\">\n";
$htmlContent .= "        <div class=\"flex items-center space-x-3 mb-4\">\n";
$htmlContent .= "           <div class=\"p-2 bg-green-100 " . ($color_scheme == 'ultimate_monolithic' ? 'rounded-none' : 'rounded-lg') . " text-green-600\"><i class=\"fa fa-mobile-alt text-xl\"></i></div>\n";
$htmlContent .= "           <h3 class=\"text-xl font-bold " . (in_array($color_scheme, ['cyberpunk', 'luxury', 'black', 'ultimate_monolithic']) ? 'text-white' : 'text-gray-800') . "\">STK Push / MPESA</h3>\n";
$htmlContent .= "        </div>\n";
$htmlContent .= "        <p class=\"" . (in_array($color_scheme, ['cyberpunk', 'black', 'ultimate_monolithic']) ? 'text-gray-400' : 'text-gray-500') . " text-sm mb-4\">Did the pop-up fail? Enter your MPESA Code.</p>\n";
$htmlContent .= "        <div class=\"space-y-3\">\n";
$htmlContent .= "          <input type=\"text\" id=\"mpesa_code\" class=\"w-full block p-2.5 " . $inputClass . "\" placeholder=\"e.g. QKD123456\">\n";
$htmlContent .= "          <button onclick=\"redeemMpesa()\" class=\"w-full text-white bg-green-600 hover:bg-green-700 " . ($color_scheme == 'ultimate_monolithic' ? 'rounded-none font-bold uppercase tracking-wider border border-green-800' : 'focus:ring-4 focus:ring-green-300 font-medium rounded-lg shadow-md') . " px-5 py-2.5 transition-all\">Verify Payment</button>\n";
$htmlContent .= "        </div>\n";
$htmlContent .= "        <p id=\"mpesaMessage\" class=\"mt-2 text-center text-xs font-bold text-green-600\"></p>\n";
$htmlContent .= "      </div>\n";

// LOGIN SECTION
$htmlContent .= "      <div class=\"" . $cardBg . " p-8 " . $shape_card_class . "\">\n";
$htmlContent .= "        <h3 class=\"text-2xl font-bold mb-6 text-center\">Member Login</h3>\n";
$htmlContent .= "        <form id=\"loginForm\" action=\"$(link-login-only)\" method=\"post\" $(if chap-id)onSubmit=\"return doLogin()\"$(endif)>\n";
$htmlContent .= "          <input type=\"hidden\" name=\"dst\" value=\"$(link-orig)\" />\n";
$htmlContent .= "          <input type=\"hidden\" name=\"popup\" value=\"true\" />\n";
$htmlContent .= "          <div class=\"mb-4\">\n";
$htmlContent .= "            <label class=\"block " . (in_array($color_scheme, ['cyberpunk', 'luxury', 'black', 'ultimate_monolithic']) ? 'text-gray-400' : 'text-gray-700') . " text-sm font-bold mb-2\">Account Number</label>\n";
$htmlContent .= "            <input id=\"usernameInput\" name=\"username\" type=\"text\" class=\"w-full p-2.5 " . $inputClass . "\" placeholder=\"Enter your access code\" required>\n";
$htmlContent .= "          </div>\n";
$htmlContent .= "          <div class=\"mb-6 hidden\">\n";
$htmlContent .= "            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Password</label>\n";
$htmlContent .= "            <input id=\"passwordInput\" name=\"password\" type=\"password\" value=\"1234\" class=\"w-full p-2.5 " . $inputClass . "\" placeholder=\"••••••••\">\n";
$htmlContent .= "          </div>\n";
$htmlContent .= "          <button id=\"submitBtn\" type=\"button\" class=\"w-full " . $btnColor . " px-5 py-3 text-center\">\n";
$htmlContent .= "            Connect Now\n";
$htmlContent .= "          </button>\n";
$htmlContent .= "        </form>\n";
$htmlContent .= "      </div>\n";

$htmlContent .= "    </div>\n"; 
$htmlContent .= "  </div>\n"; 
$htmlContent .= "</main>\n";

// FOOTER
$footerClass = "glass-dark";
if ($color_scheme == 'ultimate_monolithic') $footerClass = "bg-[#050505] border-t-2 border-[#8b0000]";

$htmlContent .= "<footer class=\"" . $footerClass . " text-white py-8 mt-auto\">\n";
$htmlContent .= "    <div class=\"container mx-auto px-4 text-center\">\n";
$htmlContent .= "        <p class=\"mb-2\">&copy; " . date("Y") . " " . htmlspecialchars($company) . ". All rights reserved.</p>\n";
$htmlContent .= "        <p class=\"text-sm opacity-60\">Support: " . htmlspecialchars($phone) . "</p>\n";
$htmlContent .= "        <div class=\"flex items-center justify-center gap-2 mt-4 text-xs opacity-70\">\n";
$htmlContent .= "            <span>System Powered by <a href=\"https://alphabridgeplus.org\" target=\"_blank\" class=\"hover:text-blue-300 transition-colors font-semibold\">Alphabridge Plus</a></span>\n";
$htmlContent .= "            <span class=\"relative flex h-3 w-3\">\n";
if ($color_scheme == 'ultimate_monolithic') {
    $htmlContent .= "              <span class=\"animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75\"></span>\n";
    $htmlContent .= "              <span class=\"relative inline-flex rounded-full h-3 w-3 bg-red-600 shadow-[0_0_8px_#ff0000]\"></span>\n";
} else {
    $htmlContent .= "              <span class=\"animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75\"></span>\n";
    $htmlContent .= "              <span class=\"relative inline-flex rounded-full h-3 w-3 bg-green-500\"></span>\n";
}
$htmlContent .= "            </span>\n";
$htmlContent .= "        </div>\n";
$htmlContent .= "    </div>\n";
$htmlContent .= "</footer>\n";


// JAVASCRIPT LOGIC
$htmlContent .= "<script>\n";

$htmlContent .= "    function getAccountNumberFromCookie() {\n";
$htmlContent .= "        const match = document.cookie.match(new RegExp('(^| )account_number=([^;]+)'));\n";
$htmlContent .= "        return match ? decodeURIComponent(match[2]) : null;\n";
$htmlContent .= "    }\n";

$htmlContent .= "    function storeAccountNumberInCookie(accountNumber) {\n";
$htmlContent .= "        const now = new Date(); now.setTime(now.getTime() + 7 * 24 * 60 * 60 * 1000);\n";
$htmlContent .= "        document.cookie = `account_number=\${encodeURIComponent(accountNumber)}; expires=\${now.toUTCString()}; path=/; SameSite=Lax`;\n";
$htmlContent .= "    }\n";

$htmlContent .= "    function generateAccountNumber() {\n";
$htmlContent .= "        const chars = \"ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789\";\n";
$htmlContent .= "        let result = \"\";\n";
$htmlContent .= "        for (let i = 0; i < 5; i++) result += chars.charAt(Math.floor(Math.random() * chars.length));\n";
$htmlContent .= "        storeAccountNumberInCookie(result);\n";
$htmlContent .= "        return result;\n";
$htmlContent .= "    }\n";

$htmlContent .= "    document.addEventListener('DOMContentLoaded', () => {\n";
$htmlContent .= "        window.scrollTo(0, 0);\n";
$htmlContent .= "        if (document.activeElement && document.activeElement.tagName === 'INPUT') {\n";
$htmlContent .= "            document.activeElement.blur();\n";
$htmlContent .= "        }\n";
$htmlContent .= "        \n";
$htmlContent .= "        const savedUser = getAccountNumberFromCookie();\n";
$htmlContent .= "        if(savedUser) {\n";
$htmlContent .= "            document.getElementById('usernameInput').value = savedUser;\n";
$htmlContent .= "            document.getElementById('passwordInput').value = '1234';\n";
$htmlContent .= "            document.getElementById('submitBtn').innerText = 'Reconnect ' + savedUser;\n";
$htmlContent .= "        }\n";
        
$htmlContent .= "        document.getElementById('submitBtn').addEventListener('click', (e) => {\n";
$htmlContent .= "            e.preventDefault();\n";
$htmlContent .= "            document.getElementById('loginForm').submit();\n";
$htmlContent .= "        });\n";
$htmlContent .= "    });\n";

// JS for Auto Display of Plans
if ($auto_manual_display == 'auto') {
    // Inject the PHP calculated plan card styling directly into JS for dynamic rendering
    $htmlContent .= "    const dynPlanCardBg = `" . $planCardBg . "`;\n";
    $htmlContent .= "    const dynPlanTextPrimary = `" . $planTextPrimary . "`;\n";
    $htmlContent .= "    const dynShapeClass = `" . $shape_card_class . "`;\n";
    
    $htmlContent .= "    async function fetchPlans() {\n";
    $htmlContent .= "        try {\n";
    $htmlContent .= "            const res = await fetch('" . APP_URL . "/index.php?_route=plugin/CreateHotspotuser&type=hotspot_plans', {\n";
    $htmlContent .= "                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({router_id: '" . $routerId . "'})\n";
    $htmlContent .= "            });\n";
    $htmlContent .= "            const data = await res.json();\n";
    $htmlContent .= "            const container = document.getElementById('plansContainer');\n";
    $htmlContent .= "            const plans = data.flatMap(r => r.plans_hotspot || []);\n";
    $htmlContent .= "            container.innerHTML = '';\n";
    $htmlContent .= "            plans.forEach(plan => {\n";
    
    $htmlContent .= "                const div = document.createElement('div');\n";
    $htmlContent .= "                let themeColor = plan.color_scheme || 'blue';\n";
    $htmlContent .= "                const safeColor = (themeColor === 'ultimate_monolithic') ? 'monolithic' : themeColor;\n"; 
    
    $htmlContent .= "                div.innerHTML = `\n";
    $htmlContent .= "                  <div onclick='handlePhoneNumberSubmission(event, \"\${plan.planId}\", \"\${plan.routerId}\")' \n";
    $htmlContent .= "                       class='cursor-pointer \${dynPlanCardBg} \${dynShapeClass} p-3 md:p-6 shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden'>\n";
    $htmlContent .= "                    <div class='flex justify-between items-start'>\n";
    $htmlContent .= "                      <div>\n";
    $htmlContent .= "                        <h4 class='text-sm md:text-xl font-bold \${dynPlanTextPrimary}'>\${plan.planname}</h4>\n";
    $htmlContent .= "                        <div class='mt-1 md:mt-2 text-lg md:text-3xl font-extrabold text-\${safeColor}-600'><span class='text-xs md:text-sm align-top'>\${plan.currency}</span> \${plan.price}</div>\n";
    $htmlContent .= "                      </div>\n";
    $htmlContent .= "                      <div class='bg-\${safeColor}-100 text-\${safeColor}-800 text-[10px] md:text-xs font-semibold px-2 py-0.5 rounded'>\${plan.validity} \${plan.timelimit || 'Hours'}</div>\n";
    $htmlContent .= "                    </div>\n";
    $htmlContent .= "                    <button class='mt-3 md:mt-4 w-full bg-\${safeColor}-600 hover:bg-\${safeColor}-500 text-white font-bold py-1.5 md:py-2 px-4 \${dynShapeClass} text-xs md:text-base transition'>Select</button>\n";
    $htmlContent .= "                  </div>\n";
    $htmlContent .= "                `;\n";
    $htmlContent .= "                container.appendChild(div);\n";
    $htmlContent .= "            });\n";
    $htmlContent .= "        } catch(e) { console.error(e); }\n";
    $htmlContent .= "    }\n";
    $htmlContent .= "    fetchPlans();\n";
}

// Payment & Login JS Logic
$htmlContent .= "    function formatPhoneNumber(p) {\n";
$htmlContent .= "        if(p.startsWith('+')) p = p.substring(1);\n";
$htmlContent .= "        if(p.startsWith('0')) p = '254' + p.substring(1);\n";
$htmlContent .= "        return p;\n";
$htmlContent .= "    }\n";

$htmlContent .= "    async function handlePhoneNumberSubmission(e, planId, routerId) {\n";
$htmlContent .= "        e.preventDefault();\n";
$htmlContent .= "        const { value: phone } = await Swal.fire({\n";
$htmlContent .= "            title: 'Enter Phone Number',\n";
$htmlContent .= "            input: 'tel',\n";
$htmlContent .= "            inputLabel: 'M-Pesa Number for Payment',\n";
$htmlContent .= "            inputPlaceholder: '0712345678',\n";
$htmlContent .= "            showCancelButton: true\n";
$htmlContent .= "        });\n";
$htmlContent .= "        if(!phone) return;\n";
$htmlContent .= "        \n";
$htmlContent .= "        let account = getAccountNumberFromCookie() || generateAccountNumber();\n";
$htmlContent .= "        document.getElementById('usernameInput').value = account;\n";
$htmlContent .= "        \n";
$htmlContent .= "        Swal.fire({title: 'Processing...', allowOutsideClick: false, didOpen: () => Swal.showLoading()});\n";
$htmlContent .= "        \n";
$htmlContent .= "        try {\n";
$htmlContent .= "            let res = await fetch('" . APP_URL . "/index.php?_route=plugin/CreateHotspotuser&type=grant', {\n";
$htmlContent .= "                method: 'POST', headers: {'Content-Type': 'application/json'},\n";
$htmlContent .= "                body: JSON.stringify({ phone_number: formatPhoneNumber(phone), plan_id: planId, router_id: routerId, account_number: account })\n";
$htmlContent .= "            });\n";
$htmlContent .= "            let data = await res.json();\n";
$htmlContent .= "            if(data.status === 'error') throw new Error(data.message);\n";
$htmlContent .= "            \n";
$htmlContent .= "            pollPayment(account);\n";
$htmlContent .= "        } catch(err) { Swal.fire('Error', err.message, 'error'); }\n";
$htmlContent .= "    }\n";

$htmlContent .= "    function pollPayment(account) {\n";
$htmlContent .= "        let interval = setInterval(async () => {\n";
$htmlContent .= "            try {\n";
$htmlContent .= "                let res = await fetch('" . APP_URL . "/index.php?_route=plugin/CreateHotspotuser&type=verify', {\n";
$htmlContent .= "                    method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({account_number: account})\n";
$htmlContent .= "                });\n";
$htmlContent .= "                let data = await res.json();\n";
$htmlContent .= "                if(data.Status === 'success') {\n";
$htmlContent .= "                    clearInterval(interval);\n";
$htmlContent .= "                    Swal.fire('Success', 'Payment Received! Connecting...', 'success');\n";
$htmlContent .= "                    document.getElementById('usernameInput').value = data.username;\n";
$htmlContent .= "                    document.getElementById('passwordInput').value = data.tyhK;\n";
$htmlContent .= "                    setTimeout(() => document.getElementById('submitBtn').click(), 1000);\n";
$htmlContent .= "                } else if(data.Status === 'danger') {\n";
$htmlContent .= "                    clearInterval(interval);\n";
$htmlContent .= "                    Swal.fire('Failed', data.Message || 'Transaction failed', 'error');\n";
$htmlContent .= "                }\n";
$htmlContent .= "            } catch(e) { console.error(e); }\n";
$htmlContent .= "        }, 3000);\n";
$htmlContent .= "    }\n";

$htmlContent .= "    async function handlePhoneLogin() {\n";
$htmlContent .= "        const phone = document.getElementById('login_phone').value;\n";
$htmlContent .= "        if(!phone) return;\n";
$htmlContent .= "        \n";
$htmlContent .= "        try {\n";
$htmlContent .= "             let res = await fetch('" . APP_URL . "/index.php?_route=plugin/CreateHotspotuser&type=check_phone_login', {\n";
$htmlContent .= "                method: 'POST', headers: {'Content-Type': 'application/json'},\n";
$htmlContent .= "                body: JSON.stringify({ phone_number: formatPhoneNumber(phone) })\n";
$htmlContent .= "            });\n";
$htmlContent .= "            let data = await res.json();\n";
$htmlContent .= "            \n";
$htmlContent .= "            if(data.status === 'success') {\n";
$htmlContent .= "                document.getElementById('usernameInput').value = data.username;\n";
$htmlContent .= "                document.getElementById('passwordInput').value = data.tyhK;\n";
$htmlContent .= "                storeAccountNumberInCookie(data.username);\n";
$htmlContent .= "                document.getElementById('phoneLoginMessage').innerText = 'Account found! Logging in...';\n";
$htmlContent .= "                document.getElementById('phoneLoginMessage').className = 'text-green-500 font-bold';\n";
$htmlContent .= "                setTimeout(() => document.getElementById('submitBtn').click(), 500);\n";
$htmlContent .= "            } else {\n";
$htmlContent .= "                throw new Error(data.message);\n";
$htmlContent .= "            }\n";
$htmlContent .= "        } catch(err) {\n";
$htmlContent .= "            document.getElementById('phoneLoginMessage').innerText = err.message;\n";
$htmlContent .= "            document.getElementById('phoneLoginMessage').className = 'text-red-500 font-bold';\n";
$htmlContent .= "        }\n";
$htmlContent .= "    }\n";
    
$htmlContent .= "    async function redeemMpesa() {\n";
$htmlContent .= "        const code = document.getElementById('mpesa_code').value;\n";
$htmlContent .= "        if(!code) return;\n";
$htmlContent .= "        try {\n";
$htmlContent .= "             let res = await fetch('" . APP_URL . "/index.php?_route=plugin/CreateHotspotuser&type=redeem_mpesa_code', {\n";
$htmlContent .= "                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ mpesa_code: code })\n";
$htmlContent .= "            });\n";
$htmlContent .= "            let data = await res.json();\n";
$htmlContent .= "            if(data.status === 'success') {\n";
$htmlContent .= "                document.getElementById('usernameInput').value = data.username;\n";
$htmlContent .= "                document.getElementById('passwordInput').value = data.tyhK;\n";
$htmlContent .= "                storeAccountNumberInCookie(data.username);\n";
$htmlContent .= "                document.getElementById('submitBtn').click();\n";
$htmlContent .= "            } else {\n";
$htmlContent .= "                document.getElementById('mpesaMessage').innerText = data.message;\n";
$htmlContent .= "                document.getElementById('mpesaMessage').classList.replace('text-green-600', 'text-red-600');\n";
$htmlContent .= "            }\n";
$htmlContent .= "        } catch(e) { console.error(e); }\n";
$htmlContent .= "    }\n";

$htmlContent .= "</script>\n";
$htmlContent .= "</body>\n";
$htmlContent .= "</html>\n";

$planStmt->close();
$mysqli->close();

// DOWNLOAD TRIGGER
if (isset($_GET['download']) && $_GET['download'] == '1') {
    $filename = "login.html";
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename=' . basename($filename));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . strlen($htmlContent));
    echo $htmlContent;
    exit;
}

if (!isset($_GET['download'])) {
   echo "This file generates the login page. Use the Download button in settings.";
}
?>
