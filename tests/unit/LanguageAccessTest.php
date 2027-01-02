<?php
use Lango7\Security\LanguageAccess;

( static function (): void {
	$can = static fn( string $code ): bool => 'ms' === $code;
	check( 'may edit all: only own language', true, LanguageAccess::canAll( array( 'ms', 'ms' ), $can ) );
	check( 'may edit all: one other language', false, LanguageAccess::canAll( array( 'ms', 'zh' ), $can ) );

	$ms = array( 'code' => 'ms', 'prefix' => 'ms', 'engine' => '' );
	$zh = array( 'code' => 'zh', 'prefix' => 'cn', 'engine' => '' );
	check( 'nothing changed', array(), LanguageAccess::affected( array( $ms, $zh ), array( $zh, $ms ) ) );
	check( 'added language is not affected', array(), LanguageAccess::affected( array( $ms ), array( $ms, $zh ) ) );
	check( 'removed language', array( 'zh' ), LanguageAccess::affected( array( $ms, $zh ), array( $ms ) ) );
	check( 'prefix changed', array( 'zh' ), LanguageAccess::affected( array( $zh ), array( array( 'prefix' => 'zh' ) + $zh ) ) );
	check( 'service changed', array( 'ms' ), LanguageAccess::affected( array( $ms ), array( array( 'engine' => 'chrome' ) + $ms ) ) );
} )();
