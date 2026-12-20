<?php
// Original illustrations for the local preview only.
function illustration($type,$color,$paper) {
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 400 300">
    <defs><linearGradient id="shade"><stop stop-opacity=".26"/><stop offset=".25" stop-color="white" stop-opacity=".16"/><stop offset=".68" stop-opacity="0"/><stop offset="1" stop-opacity=".3"/></linearGradient>
    <filter id="blur"><feGaussianBlur stdDeviation="5"/></filter></defs>
    <rect width="400" height="300" fill="'.$paper.'"/><ellipse cx="200" cy="261" rx="78" ry="5" opacity=".16" filter="url(#blur)"/>
    <g fill="'.$color.'">';
    if($type==='Bags'){
        echo '<path d="M158 136V85a42 42 0 0 1 84 0v51" stroke="'.$color.'" stroke-width="11" fill="none"/>
        <path id="bag" d="M117 102H283L293 248Q290 260 275 260H125Q108 260 107 248Z"/>
        <use href="#bag" fill="url(#shade)" opacity=".42"/>
        <path d="M116 114H284M110 241H290" stroke="white" opacity=".44" stroke-dasharray="3 2"/>
        <path d="M158 104V134M242 104V134" stroke="#111" stroke-width="9" opacity=".19"/>
        <text x="200" y="191" text-anchor="middle" font-family="Georgia" font-size="19" fill="white">Atelier.</text>';
    } elseif($type==='Watches'){
        echo '<rect x="173" y="25" width="54" height="234" rx="10"/><rect x="180" y="32" width="40" height="220" rx="6" fill="none" stroke="white" stroke-dasharray="3 3" opacity=".5"/>
        <rect x="253" y="134" width="11" height="16" rx="3" fill="#947750"/>
        <circle cx="200" cy="142" r="59" fill="#fffdf5" stroke="#c3a16b" stroke-width="6"/>';
        for($i=0;$i<360;$i+=30) echo '<path d="M200 92v7" transform="rotate('.$i.' 200 142)" stroke="#625039" stroke-width="2"/>';
        echo '<path d="M177 126L200 142L233 120" fill="none" stroke="#25332d" stroke-width="3"/><circle cx="200" cy="142" r="4"/>';
    } else {
        echo '<rect x="173" y="36" width="54" height="36" rx="5" fill="#343637"/><path id="flask" d="M173 66H227V80Q248 94 248 112V248Q248 260 236 260H164Q152 260 152 248V112Q152 94 173 80Z"/>
        <use href="#flask" fill="url(#shade)"/><path d="M153 241H247" stroke="#fff" opacity=".5"/><text x="200" y="173" text-anchor="middle" font-family="Arial" font-size="11" letter-spacing="2" fill="white">NORTH</text>';
    }
    echo '</g></svg>';
}
