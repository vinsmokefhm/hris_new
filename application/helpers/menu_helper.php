<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('build_menu')) {

    /**
     * Build HTML sidebar menu dari tree menu
     * @param array $menu_tree
     * @return string
     */

    // function build_menu($menu_tree)
    // {
    //     $html = '';

    //     foreach ($menu_tree as $menu) {

    //         // HEADER
    //         if (!empty($menu['is_header']) && $menu['is_header'] == 1) {
    //             $html .= '<li class="header fw-bold">'.htmlspecialchars($menu['label']).'</li>';
    //             continue;
    //         }

    //         $hasChildren = !empty($menu['children']);

    //         // MENU PUNYA SUBMENU (treeview)
    //         if ($hasChildren) 
    //         {
    //             $html .= '<li class="treeview">';
    //             $html .= '<a href="#">';

    //             if (!empty($menu['icon'])) {
    //                 $html .= '<i class="'.htmlspecialchars($menu['icon']).'"><span class="path1"></span><span class="path2"></span></i>';
    //             }

    //             $html .= '<span>'.htmlspecialchars($menu['label']).'</span>';
    //             $html .= '<span class="pull-right-container">
    //                         <i class="fa fa-angle-right pull-right"></i>
    //                       </span>';
    //             $html .= '</a>';

    //             $html .= '<ul class="treeview-menu">';
    //             $html .= build_menu($menu['children']);   // rekursif untuk anak-anaknya
    //             $html .= '</ul>';

    //             $html .= '</li>';
    //         }

    //         // MENU TANPA SUBMENU
    //         else 
    //         {
    //             $url = !empty($menu['url']) ? $menu['url'] : '#';
    //             // kalau URL-nya mau lewat CI3 route, bisa pakai site_url($url)
    //             // $url = !empty($menu['url']) ? site_url($menu['url']) : '#';

    //             $html .= '<li>';
    //             $html .= '<a href="'.htmlspecialchars($url).'">';

    //             if (!empty($menu['icon'])) {
    //                 $html .= '<i class="'.htmlspecialchars($menu['icon']).'"><span class="path1"></span><span class="path2"></span></i>';
    //             }

    //             $html .= htmlspecialchars($menu['label']);
    //             $html .= '</a>';
    //             $html .= '</li>';
    //         }
    //     }

    //     return $html;
    // }

    function build_menu(array $menu_tree)
    {
        $html = '';

        $currentApp  = null;
        $currentMain = null;
        $mainOpen    = false;

        foreach ($menu_tree as $menu) {

            $appNm     = $menu['mstr_app_nm'] ?? '';
            $mainTitle = $menu['mstr_title_nm'] ?? '';
            $subTitle  = $menu['sub_title'] ?? '';
            $appIcon   = $menu['func_icon'] ?? '';
            $url       = !empty($menu['link_title']) ? $menu['link_title'] : '#';

            // ====== Jika pindah APP (buat header baru) ======
            if ($currentApp !== $appNm) {

                // tutup treeview sebelumnya kalau masih kebuka
                if ($mainOpen) {
                    $html .= "</ul></li>";
                    $mainOpen = false;
                }

                $currentApp  = $appNm;
                $currentMain = null; // reset main menu ketika ganti app

                // header app
                $html .= '<li class="header">' . htmlspecialchars($currentApp) . '</li>';
            }

            // ====== Jika pindah MAIN MENU (buat treeview baru) ======
            if ($currentMain !== $mainTitle) {

                // tutup main menu sebelumnya kalau masih kebuka
                if ($mainOpen) {
                    $html .= "</ul></li>";
                }

                $currentMain = $mainTitle;
                $mainOpen = true;

                $html .= '<li class="treeview">';
                $html .= '<a href="#">';

                if (!empty($appIcon)) 
                {
                    $html .= '<i class="' . htmlspecialchars($appIcon) . '">'
                          .  '<span class="path1"></span><span class="path2"></span>'
                          .  '</i>';
                }
                else
                {
                    $html .= '<i class="icon-Layout-4-blocks">'
                          .  '<span class="path1"></span><span class="path2"></span>'
                          .  '</i>';
                }

                $html .= '<span>' . htmlspecialchars($currentMain) . '</span>';
                $html .= '<span class="pull-right-container">
                            <i class="fa fa-angle-right pull-right"></i>
                          </span>';
                $html .= '</a>';

                $html .= '<ul class="treeview-menu">';
            }

            // ====== Tambahkan SUB MENU ======
            $html .= '<li><a href="' . htmlspecialchars($url) . '">'
                  .  '<i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>'
                  .  htmlspecialchars($subTitle)
                  .  '</a></li>';
        }

        // ====== Tutup terakhir kalau masih ada yg kebuka ======
        if ($mainOpen) {
            $html .= "</ul></li>";
        }

        return $html;
    }

}
