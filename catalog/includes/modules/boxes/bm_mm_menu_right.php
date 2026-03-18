<?php

    
/*
* $Id: bm_mm_menu_right.php
* $Loc: /includes/modules/boxes/
*
* Name: zipurMenuMasterLite
* Version: 1.4.0
* Release Date: 04/03/2024
* Author: Preston Lord
* 	 phoenixaddons.com / @zipurman / plord@inetx.ca
*
* License: Commercial License
* 
* Cannot be distributed
*  
* Commercial use allowed
*  
* Cannot modify source-code for any purpose (cannot create derivative works)
*
* Comments: Copyright (c) 2021: Preston Lord - @zipurman - Intricate Networks Inc.
* 
* All rights reserved.
* 
* THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS" AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT HOLDER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
*
* (Packaged with Zipur Bundler v2.0.2)
*/



    class bm_mm_menu_right extends abstract_block_module {

        const CONFIG_KEY_BASE = 'MODULE_BOXES_MM_MENU_RIGHT_';

        function execute() {

            spl_autoload_register( [ $this, 'zipur_mm_autoloader' ] );
            $tpl_data = [ 'group' => $this->group, 'file' => __FILE__ ];

            $tpl_data = [ 'group' => $this->group, 'file' => __FILE__ ];
            include 'includes/modules/block_template.php';
        }

        /**
         * @param $class
         */
        private function zipur_mm_autoloader( $class ) {

            $path = DIR_FS_CATALOG . 'includes/apps/menu_master/classes/';
            if ( substr( $class, 0, 10 ) == 'menuMaster' ) {
                $file = $path . $class . '.php';
                if ( file_exists( $file ) ) {
                    include $file;
                }
            }

        }

        protected function get_parameters() {

            if ( version_compare( '1.0.8.3', $this->phoenix_version() ) >= 0 ) {
                $select_set_func = 'tep_cfg_select_option';
            } else {
                $select_set_func = 'Config::select_one';
            }

            return [
                'MODULE_BOXES_MM_MENU_RIGHT_STATUS'            => [
                    'title'    => 'Enable Menu Master Module',
                    'value'    => 'True',
                    'desc'     => 'Do you want to add the module to your shop?',
                    'set_func' => "$select_set_func(['True', 'False'], ",
                ],
                'MODULE_BOXES_MM_MENU_RIGHT_CONTENT_PLACEMENT' => [
                    'title'    => 'Content Placement',
                    'value'    => 'Right Column',
                    'desc'     => 'Should the module be loaded in the left or right column?',
                    'set_func' => "$select_set_func(['Right Column'], ",
                ],
                'MODULE_BOXES_MM_MENU_RIGHT_SORT_ORDER'        => [
                    'title' => 'Sort Order',
                    'value' => '105',
                    'desc'  => 'Sort order of display. Lowest is displayed first.',
                ],
            ];
        }

        function phoenix_version() {

            return trim( file_get_contents( DIR_FS_CATALOG . 'includes/version.php' ) );
        }

    }
