# La app PHP es solo un directorio de archivos en el /nix/store (inmutable,
# de solo lectura): aunque alguien comprometa PHP, no puede modificar el código.
{ lib, stdenvNoCC }:

stdenvNoCC.mkDerivation {
  pname = "php-web";
  version = "0.1.0";
  src = lib.fileset.toSource {
    root = ./.;
    fileset = ./public;
  };
  installPhase = ''
    runHook preInstall
    mkdir -p $out
    cp -r public $out/public
    runHook postInstall
  '';
}
