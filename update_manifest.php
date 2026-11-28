<?php
$json = [];
$sri = [];
foreach (["pluto", "lua"] as $runtime)
{
	$versions = scandir($runtime);
	usort($versions, "version_compare");
	foreach ($versions as $version)
	{
		if (substr($version, 0, 1) != ".")
		{
			foreach (scandir("$runtime/$version") as $file)
			{
				if (substr($file, -5) == ".wasm")
				{
					$binary = substr($file, 0, -5);
					$json[$binary] ??= [];
					$json[$binary][$version] = "https://pluto-lang.org/wasm-builds/$runtime/$version/$binary.js";
				}
				elseif (substr($file, 0, 3) == "lib")
				{
					$url = "https://pluto-lang.org/wasm-builds/$runtime/$version/$file";
					$hash = "sha384-" . base64_encode(hash_file("sha384", "$runtime/$version/$file", true));
					$type = substr($file, -4) == ".mjs" ? ' type="module"' : "";
					$tag = "<script$type src=\"$url\" integrity=\"$hash\" crossorigin=\"anonymous\"></script>";
					$sri["$runtime $version"][] = $tag;
				}
			}
		}
	}
}
file_put_contents("manifest.json", json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

$md = "# Subresource Integrity (SRI)\n";
foreach ($sri as $heading => $tags)
{
	$md .= "## $heading\n```html\n" . implode("\n", $tags) . "\n```\n";
}
file_put_contents("SRI.md", $md);
