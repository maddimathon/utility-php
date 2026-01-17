#!/usr/bin/env node
// @ts-check
'use strict';

/**
 * @import { Config, Stage } from "@maddimathon/build-utilities"
 */

import {
    BuildStage,
} from '@maddimathon/build-utilities';

import { Build } from './classes/Build.js';
// import { Document } from './classes/Document.js';

const _defaults = {
    build: BuildStage.prototype.ARGS_DEFAULT,
};

/**
 * @type {Config}
 */
const config = {

    title: 'Utility PHP',
    launchYear: '2026',

    stages: {

        build: [
            Build,
            {
                document: false,
                minimize: false,

                /**
                 * @param {Stage} _stage
                 */
                prettify: ( _stage ) => {

                    return {
                        ..._defaults.build.prettify( _stage ),

                        html: undefined,
                        js: undefined,
                        ts: undefined,
                        yaml: undefined,
                    };
                },

                test: false,
            },
        ],

        compile: {

            files: {

                src: [
                    'php',
                ],
            },

            scss: false,
            ts: false,
        },

        document: false,
        // document: [ Document, {

        //     entryPoints: [
        //         'src/ts/index.ts',
        //     ],

        //     typeDoc: {

        //         categorizeByGroup: false,

        //         out: 'docs_typedoc',

        //         projectDocuments: [
        //             // 'README.md',
        //             // 'CHANGELOG.md',
        //             // 'LICENSE.md',
        //             // 'src/docs/*.md',
        //         ],
        //     },
        // } ],

        release: {

            /**
             * @param {Stage}    _stage
             * @param {string[]} _defaultPaths
             * 
             * @return {string[]}
             */
            commit: ( _stage, _defaultPaths = [] ) => _defaultPaths.filter(
                _path => _path.match( /(^\s*|\.\/)dist(\/|\s*$)/gi ) === null
            ),
        },

        test: false,
    },
};

export default config;
