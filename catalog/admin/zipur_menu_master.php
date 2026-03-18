<?php

    


/*
* $Id: zipur_menu_master.php
* $Loc: /admin/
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







    if ( empty( $zipinline ) ) {

        //this define used for file security
        define( 'MENU_MASTER', 'Phoenix Menu Master' );

        require 'includes/application_top.php';
    }

    if (file_exists(DIR_FS_CATALOG . 'includes/apps/menu_master/admin/languages/' . $language . '/zipur_menu_master.php')) {
        require( DIR_FS_CATALOG . 'includes/apps/menu_master/admin/languages/' . $language . '/zipur_menu_master.php' );
    } else {
        //If language not available - load english
        require( DIR_FS_CATALOG . 'includes/apps/menu_master/admin/languages/english/zipur_menu_master.php' );
    }

    require( DIR_FS_CATALOG . 'includes/apps/menu_master/admin/base.php' );

    if ( empty( $commtype ) ) {
        require 'includes/template_bottom.php';
        require 'includes/application_bottom.php';
    }




