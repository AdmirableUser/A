package com.prueba.prueba.Controllers;

import com.prueba.prueba.Models.Producto;
import com.prueba.prueba.Service.ProductoService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@CrossOrigin("*")
@RequiredArgsConstructor
@RequestMapping("/api/productos")
public class ProductoController {
    private final ProductoService productoService;

    // GET /api/productos -> consultar todos los productos
    @GetMapping
    public List<Producto> listarProductos(){
        return productoService.listarProductos();
    }

    // GET /api/productos/{id} -> buscar un producto por ID
    @GetMapping("/{id}")
    public ResponseEntity<Producto> buscarProducto(@PathVariable Integer id){
        return productoService.buscarIDProducto(id)
                .map(ResponseEntity::ok)
                .orElse(ResponseEntity.notFound().build());
    }

    // POST /api/productos -> registrar un producto
    @PostMapping
    @ResponseStatus(HttpStatus.CREATED)
    public Producto guardarProducto(@RequestBody Producto producto){
        return productoService.guardarProducto(producto);
    }
}
