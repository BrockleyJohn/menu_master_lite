<?php

    


/*
* $Id: mmMenuAboveFooter.php
* $Loc: /includes/hooks/shop/siteWide/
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






    class hook_shop_siteWide_mmMenuAboveFooter {

        function listen_injectBeforeFooter() {

            spl_autoload_register( [ $this, 'zipur_mm_autoloader' ] );

            $mmDraw = new menuMasterDraw();
            $mmDraw->loadJSON();
            $mmDraw->drawMenus( 7, 1 );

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

    }
