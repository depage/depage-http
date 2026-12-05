<?php

use PHPUnit\Framework\TestCase;

/**
 * General tests for the url helper class.
 **/
class UrlTest extends TestCase
{
    // {{{ testGetRelativePathToSibling()
    public function testGetRelativePathToSibling()
    {
        $url = new \Depage\Http\Url("dir/a/page.html");

        $this->assertSame("../b/other.html", $url->getRelativePathTo("dir/b/other.html"));
    }
    // }}}
    // {{{ testGetRelativePathToSameDir()
    public function testGetRelativePathToSameDir()
    {
        $url = new \Depage\Http\Url("dir/a/page.html");

        $this->assertSame("other.html", $url->getRelativePathTo("dir/a/other.html"));
    }
    // }}}
    // {{{ testGetRelativePathToParent()
    public function testGetRelativePathToParent()
    {
        $url = new \Depage\Http\Url("dir/sub/page.html");

        $this->assertSame("../other.html", $url->getRelativePathTo("dir/other.html"));
    }
    // }}}
    // {{{ testGetRelativePathToUnrelated()
    public function testGetRelativePathToUnrelated()
    {
        $url = new \Depage\Http\Url("a/b/page.html");

        $this->assertSame("../../x/y.html", $url->getRelativePathTo("x/y.html"));
    }
    // }}}
    // {{{ testGetRelativePathToSelf()
    public function testGetRelativePathToSelf()
    {
        // linking to the current path resolves to an empty string
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame("", $url->getRelativePathTo("dir/page.html"));
    }
    // }}}
    // {{{ testGetRelativePathToEmpty()
    public function testGetRelativePathToEmpty()
    {
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame("", $url->getRelativePathTo(""));
    }
    // }}}

    // {{{ testGetAbsolutePathToAbsolute()
    public function testGetAbsolutePathToAbsolute()
    {
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame("/other.html", $url->getAbsolutePathTo("/other.html"));
    }
    // }}}
    // {{{ testGetAbsolutePathToForeignHost()
    public function testGetAbsolutePathToForeignHost()
    {
        // urls with a host are passed through unchanged
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame(
            "https://example.com/other.html",
            $url->getAbsolutePathTo("https://example.com/other.html")
        );
    }
    // }}}
    // {{{ testGetAbsolutePathToSibling()
    public function testGetAbsolutePathToSibling()
    {
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame("dir/other.html", $url->getAbsolutePathTo("other.html"));
    }
    // }}}
    // {{{ testGetAbsolutePathToSubPath()
    public function testGetAbsolutePathToSubPath()
    {
        $url = new \Depage\Http\Url("dir/page.html");

        $this->assertSame("dir/sub/other.html", $url->getAbsolutePathTo("sub/other.html"));
    }
    // }}}
    // {{{ testGetAbsolutePathWithDotSegments()
    public function testGetAbsolutePathWithDotSegments()
    {
        $url = new \Depage\Http\Url("dir/old/page.html");

        // "." keeps the current level, ".." goes up one level
        $this->assertSame("dir/new.html", $url->getAbsolutePathTo("./../new.html"));
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
