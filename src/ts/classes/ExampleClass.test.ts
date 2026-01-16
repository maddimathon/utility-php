/**
 * @since 1.1.0+tmpl
 * 
 * @packageDocumentation
 */
/*!
 * @maddimathon/template-npm-library@___CURRENT_VERSION___
 * @license MIT
 */

import type { Test } from '@maddimathon/utility-typescript/types';
import { describe, expect, test } from '@jest/globals';

import { ExampleClass } from './ExampleClass.js';


describe( 'ExampleClass', () => {

    const exClass = new ExampleClass();

    test( 'ExampleClass.test()', () => {

        const result = exClass.test();

        expect( exClass.test() ).toBe( 'hello' );

        type _Tests = [
            Test.Expect<Test.Exactly<typeof result, "hello">>,
        ];

        // as tests[0] only so that type is used
        true as _Tests[ 0 ];
    } );
} );
