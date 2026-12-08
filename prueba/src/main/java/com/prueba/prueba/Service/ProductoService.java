package com.prueba.prueba.Service;

import com.prueba.prueba.Models.Producto;
import com.prueba.prueba.Repository.ProductoRepository;
import lombok.AllArgsConstructor;
import org.springframework.http.HttpStatus;
import org.springframework.stereotype.Service;
import org.springframework.web.server.ResponseStatusException;

import java.util.List;
import java.util.Optional;

@Service
@AllArgsConstructor
public class ProductoService {
    private final ProductoRepository productoRepository;

    public List<Producto> listarProductos(){
        return productoRepository.findAll();
    }

    public Optional<Producto> buscarIDProducto(Integer id){
        return productoRepository.findById(id);
    }

    public Producto guardarProducto(Producto producto){
        if (producto.getNombre() == null || producto.getNombre().isBlank()) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "El nombre es obligatorio");
        }
        if (producto.getPrecio() == null || producto.getPrecio() < 0) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "El precio debe ser 0 o mayor");
        }
        if (producto.getCantidad() == null || producto.getCantidad() < 0) {
            throw new ResponseStatusException(HttpStatus.BAD_REQUEST, "La cantidad debe ser 0 o mayor");
        }
        producto.setId(null); // el ID lo pone la base de datos
        producto.setNombre(producto.getNombre().trim());
        return productoRepository.save(producto);
    }
}
