package com.example.my_book.ui.books

import android.content.Intent
import android.os.Bundle
import android.view.MenuItem
import android.view.View
import android.widget.PopupMenu
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import androidx.recyclerview.widget.GridLayoutManager
import com.example.my_book.adapter.BooksAdapter
import com.example.my_book.data.api.Network
import com.example.my_book.data.repository.BookRepository
import com.example.my_book.databinding.ActivityBooksBinding
import com.example.my_book.vm.BooksViewModel
import com.example.my_book.R

class BooksActivity : AppCompatActivity() {

    private lateinit var binding: ActivityBooksBinding
    private lateinit var vm: BooksViewModel
    private lateinit var adapter: BooksAdapter

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        binding = ActivityBooksBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.toolbar.setOnMenuItemClickListener { item ->
            when (item.itemId) {
                R.id.action_add -> {
                    startActivity(Intent(this, AddEditBookActivity::class.java))
                    true
                }
                R.id.action_profile -> {
                    Toast.makeText(this, "Profile clicked", Toast.LENGTH_SHORT).show()
                    true
                }
                else -> false
            }
        }


        vm = BooksViewModel(BookRepository(Network.api, this))

        adapter = BooksAdapter(
            onClick = { book ->
                startActivity(
                    Intent(this, BookDetailActivity::class.java)
                        .putExtra("book_id", book.id)
                )
            },
            onMenu = { book, view ->
                showMenu(book, view)
            }
        )

        binding.rvBooks.layoutManager = GridLayoutManager(this, 2)
        binding.rvBooks.adapter = adapter

        binding.swipe.setOnRefreshListener {
            vm.loadBooks()
        }

        vm.list.observe(this) {
            adapter.submitList(it)
            binding.swipe.isRefreshing = false
        }

        vm.error.observe(this) {
            it?.let { msg ->
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }

        vm.loadBooks()
    }

    private fun showMenu(book: com.example.my_book.data.model.Book, anchor: View) {
        val popup = PopupMenu(this, anchor)
        popup.menu.add("Edit")
        popup.menu.add("Delete")

        popup.setOnMenuItemClickListener { item: MenuItem ->
            when (item.title) {
                "Edit" -> {
                    startActivity(
                        Intent(this, AddEditBookActivity::class.java)
                            .putExtra("book_id", book.id)
                    )
                }
                "Delete" -> {
                    vm.deleteBook(book.id) { ok, msg ->
                        if (ok) {
                            Toast.makeText(this, "Deleted", Toast.LENGTH_SHORT).show()
                            vm.loadBooks()
                        } else {
                            Toast.makeText(this, msg ?: "Error", Toast.LENGTH_SHORT).show()
                        }
                    }
                }
            }
            true
        }
        popup.show()
    }

    override fun onResume() {
        super.onResume()
        vm.loadBooks()
    }
}
