#!/usr/bin/env node
'use strict';
// @ts-check
/*
 * @package @maddimathon/utility-php
 * @author Maddi Mathon (www.maddimathon.com)
 * 
 * @license MIT
 */

/**
 * @import { Stage } from "@maddimathon/build-utilities"
 */

import {
    DocumentStage,
} from '@maddimathon/build-utilities';

/**
 * Extension of the built-in one.
 */
export class Document extends DocumentStage {

    /**
     * @type {Stage.SubStage.Document[]}
     * 
     * @override
     * @readonly
     */
    subStages = [
        // 'typeDoc',
        // // @ts-expect-error
        // 'phpDoc',
        'replace',
    ];

    /**
     * @protected
     */
    async phpDoc() {
        // this.console.progress( 'running phpDoc...', 1 );

        // const phpPaths = this.fs.glob( 'src/php/**/*.php', {
        //     absolute: false,
        //     ignore: [
        //         'src/php/init.php',
        //     ],
        // } );
        // this.console.vi.progress( { phpPaths }, 2 );

        // const cmd = `./vendor/bin/phpdoc -d src/php/init.php ${ phpPaths.map(
        //     path => `-f ${ path }`
        // ).join( ' ' ) } -t docs`;

        // this.console.vi.progress( { cmd }, 2 );
        // this.console.nc.cmd( cmd );
    }
}